<?php
// 窯元 → 地図でまとめて修正：全窯元のピンを1枚の地図でドラッグし、まとめて保存する
add_action('admin_menu', function () {
	add_submenu_page('edit.php?post_type=pottery', '地図でまとめて修正', '地図でまとめて修正', 'edit_posts', 'ok-kiln-map', 'ok_kiln_map_page');
});

add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'pottery_page_ok-kiln-map') return;
	wp_enqueue_style('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', [], '1.9.4');
	wp_enqueue_script('leaflet', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], '1.9.4', true);
});

function ok_kiln_map_page() {
	$saved = 0;
	if (isset($_POST['ok_pins']) && check_admin_referer('ok_kiln_map')) {
		$pins = json_decode(wp_unslash($_POST['ok_pins']), true) ?: [];
		foreach ($pins as $id => $ll) {
			$id = (int) $id;
			if (!$id || !current_user_can('edit_post', $id) || get_post_type($id) !== 'pottery') continue;
			$lat = round((float) $ll[0], 6); $lng = round((float) $ll[1], 6);
			if (function_exists('update_field')) { update_field('field_ok_lat', $lat, $id); update_field('field_ok_lng', $lng, $id); }
			else { update_post_meta($id, 'lat', $lat); update_post_meta($id, 'lng', $lng); }
			$saved++;
		}
	}
	$list = [];
	foreach (get_posts(['post_type' => 'pottery', 'post_status' => ['publish', 'draft', 'private'], 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']) as $p) {
		$list[] = ['id' => $p->ID, 'n' => $p->post_title, 'lat' => (float) get_post_meta($p->ID, 'lat', true), 'lng' => (float) get_post_meta($p->ID, 'lng', true), 'a' => (string) get_post_meta($p->ID, 'showroom_address', true)];
	} ?>
	<div class="wrap">
	<h1>窯元の位置を地図でまとめて修正</h1>
	<?php if ($saved) echo '<div class="notice notice-success"><p>' . $saved . '件の位置を保存しました。</p></div>'; ?>
	<p>ピンをドラッグして展示場の建物に合わせ、最後に「まとめて保存」を押します。動かしたピンは赤くなります。左の一覧で窯元名を押すとそのピンへ移動し、位置のない窯元は押した後に地図をクリックするとピンが立ちます。</p>
	<form method="post" id="okmf"><?php wp_nonce_field('ok_kiln_map'); ?><input type="hidden" name="ok_pins" id="ok_pins">
	<div style="display:flex;gap:16px;align-items:flex-start">
		<ol id="oklist" style="flex:0 0 240px;margin:0;padding-left:20px;max-height:640px;overflow:auto;background:#fff;border:1px solid #ddd;padding-top:8px;padding-bottom:8px"></ol>
		<div id="okmap" style="flex:1;height:640px"></div>
	</div>
	<p><button class="button button-primary button-hero" type="submit">まとめて保存（<span id="okcnt">0</span>件）</button></p>
	</form></div>
	<style>.okl{background:#0f4164;color:#fff;padding:1px 6px;font-size:12px;white-space:nowrap;border:0;box-shadow:none}.okl.ch{background:#b32d2e}#oklist li{cursor:pointer;padding:3px 0}#oklist li.none{color:#b32d2e}#oklist li.ch{font-weight:700;color:#b32d2e}</style>
	<script>
	window.addEventListener('load', function () {
	  var data = <?php echo wp_json_encode($list); ?>, changed = {}, markers = {}, pending = null;
	  var map = L.map('okmap', { maxZoom: 21 }).setView([33.2345, 129.8925], 17);
	  var photo = L.tileLayer('https://cyberjapandata.gsi.go.jp/xyz/seamlessphoto/{z}/{x}/{y}.jpg', { maxZoom: 21, maxNativeZoom: 18, attribution: '国土地理院' }).addTo(map);
	  var std = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 21, maxNativeZoom: 19, attribution: '© OpenStreetMap' });
	  L.control.layers({ '写真': photo, '地図': std }).addTo(map);
	  var list = document.getElementById('oklist'), pts = [];
	  function mark(d, ll) {
	    changed[d.id] = [ll.lat, ll.lng];
	    document.getElementById('okcnt').textContent = Object.keys(changed).length;
	    d.li.className = 'ch';
	    var t = markers[d.id].getTooltip(); if (t) t.getElement() && t.getElement().classList.add('ch');
	  }
	  function addMarker(d, ll) {
	    var m = L.marker(ll, { draggable: true }).addTo(map).bindTooltip(d.n, { permanent: true, direction: 'top', offset: [0, -30], className: 'okl' });
	    m.on('dragend', function () { mark(d, m.getLatLng()); });
	    markers[d.id] = m;
	  }
	  data.forEach(function (d) {
	    var li = document.createElement('li'); li.textContent = d.n; d.li = li; list.appendChild(li);
	    if (d.lat && d.lng) { addMarker(d, [d.lat, d.lng]); pts.push([d.lat, d.lng]); } else li.className = 'none';
	    li.addEventListener('click', function () {
	      if (markers[d.id]) { map.setView(markers[d.id].getLatLng(), 20); markers[d.id].openTooltip(); }
	      else { pending = d; li.textContent = d.n + '（地図をクリック）'; }
	    });
	  });
	  map.on('click', function (e) { if (!pending) return; var d = pending; pending = null; d.li.textContent = d.n; addMarker(d, e.latlng); mark(d, e.latlng); });
	  if (pts.length) map.fitBounds(pts, { padding: [40, 40], maxZoom: 18 });
	  document.getElementById('okmf').addEventListener('submit', function () { document.getElementById('ok_pins').value = JSON.stringify(changed); });
	  window.addEventListener('beforeunload', function (e) { if (Object.keys(changed).length && !document.getElementById('ok_pins').value) { e.preventDefault(); e.returnValue = ''; } });
	});
	</script>
<?php }
