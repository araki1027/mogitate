環境構築
Dockerビルド
・git@github.com:araki1027/mogitate.git
・docker-compose up -d --build

Laravel環境構築
・docker-compose exec php bash
・composer install
・cp .env.example .env

開発環境
・商品一覧画面　http://localhost/products
・商品詳細画面　http://localhost/products/detail/{productId}
・商品登録画面　http://localhost/products/register
・phpMyadmin 　http://localhost:8080/

使用技術（実行環境）
・mysql  8.0.26
・nginx  1.21.1

ER
https://drive.google.com/file/d/1VPp1atrY9c5vDm1FGQ7sttgkwvUL7QCF/view?usp=drive_link
