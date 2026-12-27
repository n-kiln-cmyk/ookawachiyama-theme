# 大川内山サイト テーマ

imari-ookawachiyama.com の WordPress テーマと、自動更新の仕組み。

- `theme/ookawachiyama/` テーマ本体
- `dist/` 配布ファイル（`python3 build.py` で作る）
- `updater/ookawachiyama-updater.php` サイト側の自動更新（`wp-content/mu-plugins/` に手で置く。GitHub からは更新されない）

更新の手順: テーマを直す → `style.css` の Version を上げる → `python3 build.py` → main に push。
サイトが約5分おきに確認し、テーマのフォルダだけを入れ替える。表示が壊れたら前の版に自動で戻る。

パスワードや鍵はこのリポジトリに置かない。
