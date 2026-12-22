# 从 1.2 升级到 1.3

## 命名空间更名

`Affiaccount` 是拼写错误（公众号的正确拼写为 Offiaccount），1.3 起统一更名为 `Offiaccount`：

| 1.2                             | 1.3                              |
| ------------------------------- | -------------------------------- |
| `...\Wechat\Affiaccount\User`     | `...\Wechat\Offiaccount\User`     |
| `...\Wechat\Affiaccount\UserInfo` | `...\Wechat\Offiaccount\UserInfo` |

替换示例：

```php
// 1.2
use Siganushka\ApiFactory\Wechat\Affiaccount\User;
use Siganushka\ApiFactory\Wechat\Affiaccount\UserInfo;

// 1.3
use Siganushka\ApiFactory\Wechat\Offiaccount\User;
use Siganushka\ApiFactory\Wechat\Offiaccount\UserInfo;
```

使用依赖注入的应用，检查 `services.yaml` 中手动声明的服务 ID、以及 `debug:container` 输出里带 `Affiaccount` 的条目，一并替换。

> 业务代码中仅使用了其它子命名空间（`Core`、`Oauth`、`Miniapp`、`Message`、`Jsapi` 等）时，无需修改。

## 依赖

- `siganushka/api-factory` 升级到 `^1.3`
