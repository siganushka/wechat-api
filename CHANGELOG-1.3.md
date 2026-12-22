# 更新日志

## 1.3.0 (2026-12-22)

### 变更

- 命名空间 `Affiaccount` 更名为 `Offiaccount`（原拼写有误，公众号对应 Official Account）
  - `Siganushka\ApiFactory\Wechat\Affiaccount\User` → `Siganushka\ApiFactory\Wechat\Offiaccount\User`
  - `Siganushka\ApiFactory\Wechat\Affiaccount\UserInfo` → `Siganushka\ApiFactory\Wechat\Offiaccount\UserInfo`
- 依赖 `siganushka/api-factory: ^1.3`，与同批发布的组件版本对齐

### 其它

- 示例文件同步更名为 `example/offiaccount_user.php`、`example/offiaccount_userinfo.php`
- 补充配置 URL 与扩展键部分覆盖场景的测试
- 更新文档中的微信官方文档链接
- GitHub Actions 增加 PHP 8.6、8.7，并使用 `--testdox` 输出

> 本版本包含命名空间更名（BC），升级步骤见 `UPGRADE-1.3.md`。
