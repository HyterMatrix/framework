# HyterMatrix Framework 维护说明

在 `main` 上维护发行版。`8.x` 用于跟踪上游，修复与新功能从 `main` 建立分支，并附带回归测试。

## 同步上游

首次配置上游时执行以下命令。已有 `upstream` 的工作区可跳过。

```sh
git remote add --no-tags -t 8.x upstream https://github.com/top-think/framework.git
```

先拉取上游分支，再按需取回指定版本。将上游发布标签存放在远程跟踪引用下，避免混入本仓库的发行标签。

```sh
git fetch upstream --no-tags
read -r tag  # 输入要同步的上游标签，包含前缀 v
git fetch upstream --no-tags "refs/tags/$tag:refs/remotes/upstream/releases/$tag"
git log --oneline "upstream/releases/$tag..upstream/8.x"
```

在从 `main` 建立的同步分支上，用 `git cherry-pick -x` 引入单个修复，或用 `git merge "upstream/releases/$tag"` 合并完整版本。合并前检查前置提交、已应用的补丁及已知安全公告。

## 发布

1. 首版为 `v1.1.4`。完整同步上游后跟进次版本和修订号，自主修改或单独引入补丁时递增第四位。
2. 修改 `src/think/App.php` 的 `VERSION`，使用不带 `v` 的发行版本。框架包不声明 `replace`。更新上游兼容基准时，在业务项目根目录的 `composer.json` 中同步调整 `replace` 的精确版本。保留原有的命名空间、公开方法和服务发现协议。
3. 执行以下检查，并在应用中验证安装、命令行、路由和异常响应。

```sh
composer validate --strict
composer install
vendor/bin/phpunit
```

4. 提交后在通过测试的提交上创建 `v` 开头的 Git 标签。发布到远程时只推送本发行版所需的分支和标签。使用 VCS 安装前，确认远程默认分支是包含新包名的 `main`。

修改上游文件时保留原有署名和许可声明，并标记修改。
