<h2 align="center">Supporting Enqueue</h2>

Enqueue is an MIT-licensed open source project with its ongoing development made possible entirely by the support of community and our customers. If you'd like to join them, please consider:

- [Become a sponsor](https://www.patreon.com/makasim)
- [Become our client](http://forma-pro.com/)

---

# Amazon SQS Transport

[![Gitter](https://badges.gitter.im/php-enqueue/Lobby.svg)](https://gitter.im/php-enqueue/Lobby)
[![Build Status](https://img.shields.io/github/actions/workflow/status/php-enqueue/sqs/ci.yml?branch=master)](https://github.com/php-enqueue/sqs/actions?query=workflow%3ACI)
[![Total Downloads](https://poser.pugx.org/enqueue/sqs/d/total.png)](https://packagist.org/packages/enqueue/sqs)
[![Latest Stable Version](https://poser.pugx.org/enqueue/sqs/version.png)](https://packagist.org/packages/enqueue/sqs)

This is an implementation of Queue Interop specification. It allows you to send and consume message using [Amazon SQS](https://aws.amazon.com/sqs/) service.

## Resources

* [Site](https://enqueue.forma-pro.com/)
* [Documentation](https://php-enqueue.github.io/transport/sqs/)
* [Questions](https://gitter.im/php-enqueue/Lobby)
* [Issue Tracker](https://github.com/php-enqueue/enqueue-dev/issues)

## License

It is released under the [MIT License](LICENSE).

## 上流（php-enqueue/sqs）との違い

- 受信したメッセージの `message_id` を、SQS が振った MessageId で上書きしない（上流は php-enqueue/enqueue-dev#992 で上書きするようにした）。`message_id` は送信側が付けた ID のまま返る。上流を取り込むときは、この違いを残す

## 開発環境

`docker/php83` は shippinno/shippinno-php7.4 の `docker/php83`（`feature/php83` のコミット `ad52754`）をそのまま写したもので、本体と同じ PHP・拡張・php.ini でテストできる。ここだけで書き換えず、本体側の変更に合わせて写し直す。

依存はすべて公開パッケージなので、取得に GitHub のトークンは要らない。

```bash
# 依存の取得
docker compose run --rm -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer php composer install

# テスト（Tests/Functional と Tests/Spec の SQS に接続するテストは、環境変数 SQS_DSN が無いと skip される）
docker compose run --rm -u "$(id -u):$(id -g)" php vendor/bin/phpunit

# SQS に接続するテストも流す（SQS_DSN はシェルの環境変数に入れておき、値はコマンドに書かない）
docker compose run --rm -u "$(id -u):$(id -g)" -e SQS_DSN php vendor/bin/phpunit
```

SQS_DSN の形式は `sqs:?key=...&secret=...&region=...`。SQS 互換のローカルサーバー（ElasticMQ など）に向けるときは `&endpoint=http://<host>:9324` を足す。テストはキューを作り、一部は消さずに残すので、本番のアカウントには向けず、検証用のアカウントか ElasticMQ などに向ける。
