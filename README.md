# Composer Installer for XE

Composer를 통해 XE 플러그인을 `plugins/` 디렉터리에 설치하는 Composer 플러그인입니다.

## 요구 사항

- PHP 7.1 이상
- Composer 2.x

Composer 1을 사용하는 프로젝트는 `xpressengine/installer` 1.x를 사용하세요.

## 설치

```bash
composer require "xpressengine/installer:^2.0"
```

Composer 2.2 이상에서는 플러그인 실행 허용 설정이 필요할 수 있습니다.

```bash
composer config allow-plugins.xpressengine/installer true
```

## 플러그인 패키지 설정

XE 플러그인으로 설치하려면 `composer.json`에 다음 조건을 충족해야 합니다.

- `type`: `xpressengine-plugin`
- `name`: `xpressengine-plugin/<package-name>`

### 예시

```json
{
    "name": "xpressengine-plugin/example",
    "type": "xpressengine-plugin"
}
```

위 패키지는 `plugins/example` 디렉터리에 설치됩니다.

## 참고 문서

- [Composer Schema](https://getcomposer.org/doc/04-schema.md)
- [XE3 플러그인 개발 가이드](https://xpressengine.gitbook.io/xpressengine-manual/ko/d50c-b7ec-adf8-c778)
