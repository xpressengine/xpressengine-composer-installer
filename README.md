# Composer Installer for XE

Composer를 통해 XE 플러그인을 `plugins/` 디렉터리에 설치하는 Composer 플러그인입니다.

## 요구 사항

- PHP 8.3 이상 (8.x)
- Composer 2.x

위 요구 사항은 현재 개발 브랜치 기준입니다. 배포된 버전의 요구 사항은 해당 릴리스에서 확인하세요.

## 설치

```bash
composer require xpressengine/installer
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
