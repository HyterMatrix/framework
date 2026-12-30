# HyterMatrix Framework

PHP 8.0 及以上版本可用。框架包名为 `hytermatrix/framework`，保留 `think\` 命名空间、助手函数、服务发现和 `php think` 命令。

## 在已有项目中使用

如果 Packagist 已收录该包，可以直接使用默认包源。也可以在应用根目录指定 GitHub 仓库。

```sh
composer config repositories.hytermatrix vcs https://github.com/HyterMatrix/framework.git
```

由业务项目声明对 `topthink/framework` 的替代关系。在业务项目的 `composer.json` 中一次完成以下调整，保留其余依赖和配置。

1. 从 `require` 移除 `topthink/framework`，加入 `"hytermatrix/framework": "1.1.4"`。
2. 在与 `require` 同级的 `replace` 中，将 `topthink/framework` 设为该发行版经过验证的上游兼容版本。具体版本随项目私有配置维护，不能填自主发行版本或 `*`。
3. 统一更新依赖。分开执行卸载和安装，可能让依赖旧包名的扩展再次拉入原内核。

```sh
composer update topthink/framework hytermatrix/framework
composer dump-autoload --optimize --strict-ambiguous
php think version
```

新项目配置好上述两项后执行 `composer install`。确认 `composer.lock` 的安装列表中只有 `hytermatrix/framework` 这一套内核，再将锁文件与项目配置一起提交。应用保留原有的入口文件和目录结构。

## 版本与异常页

```php
use think\facade\App;

app()->version();  // 1.1.4
App::version();    // 1.1.4
```

`php think version` 和 `php think -V` 均显示 `HyterMatrix Framework v1.1.4`。使用版本号判断框架能力的应用或扩展需要复核比较条件。

默认 HTML 异常页仅在调试模式下显示发行版名称和版本。生产环境请关闭 `APP_DEBUG`，保持 `app.show_error_msg` 为 `false`，并将 Web 根目录指向应用的 `public/`。

应用和扩展可以单独生成页面内容。使用初始项目骨架时，请检查以下位置。

- 替换 `app/controller/Index.php` 中的欢迎页和示例问候语，移除 `route/app.php` 中的演示路由。
- 使用 `topthink/think-trace` 2.0 调试时，可将 `config/trace.php` 的 `type` 设为 `Console`，避免 HTML 调试面板注入带有旧标识的 Cookie 脚本。
- 自定义错误页由应用的 `app.exception_tmpl` 和 `app.http_exception_template` 决定。

## 开发与许可

参见[维护说明](CONTRIBUTING.md)。本发行版由 HyterMatrix 维护，保留[上游版权及商标声明](LICENSE.txt)，采用 [Apache License 2.0](LICENSE)。
