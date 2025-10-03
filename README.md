# 🚀 Docker Multi-PHP Development Environment

This repository contains a versatile **Docker Compose** setup designed for local web development. It allows you to run a single project, powered by **Nginx**, across multiple PHP versions (**7.3, 7.4, 8.3**) concurrently. This is ideal for testing code compatibility, maintaining legacy applications, and smooth migration paths.

---

🇨🇳 Docker Compose 多版本 PHP 开发环境
此仓库包含一个功能强大的 Docker Compose 配置，专为本地 Web 开发而设计。它允许您通过 Nginx 运行一个项目，并在 7.3、7.4、8.3 三个不同的 PHP 版本上并行测试。

## 📋 Services Overview

| Service Name | Purpose | Base Image | Extensions Installed |
| :--- | :--- | :--- | :--- |
| **nginx** | Web Server & Reverse Proxy | `nginx:alpine` | N/A |
| **php83** | Primary PHP Processor | `php:8.3-fpm-alpine` | PDO, Redis, MongoDB, **Xdebug 3**, GD, Intl, BCMath, Soap |
| **php74** | Legacy PHP Processor | `php:7.4-fpm-alpine` | PDO, Redis, MongoDB, **Xdebug 2**, GD, Intl, BCMath, Soap |
| **php73** | Legacy PHP Processor | `php:7.3-fpm-alpine` | PDO, Redis, MongoDB, **Xdebug 2**, GD, Intl, BCMath, Soap |
| **db8** | Primary Database (MySQL) | `mysql:8.0` | N/A |
| **db57** | Legacy Database (MySQL) | `mysql:5.7` | N/A |
| **redis** | Caching/Session Storage | `redis:alpine` | N/A |
| **mongo** | NoSQL Database | `mongo:5.0` | N/A |

---

## ✨ Key Features

* **Multi-Version PHP:** Easily switch between PHP versions by adjusting the Nginx configuration.
* **Comprehensive Extensions:** All PHP services are pre-configured with essential extensions including **GD** (image manipulation), **Intl**, **BCMath**, **Soap**, and both **Redis** and **MongoDB** drivers.
* **Ready for Debugging:** **Xdebug** is installed on all PHP services (V2 for 7.x, V3 for 8.x) and configured to connect back to the host via `host.docker.internal:9003`.
* **Apple Silicon (M1/M2/M3) Compatibility:** All database and standard services are configured with `platform: linux/amd64` to ensure reliable operation on Apple Silicon Macs using the Rosetta 2 emulation layer.

---

## 🚀 使用指南 (Usage Guide)

### 1. 准备工作

确保你的项目目录结构如下：

.
├── docker-compose.yml
├── Dockerfile.php73
├── Dockerfile.php74
├── Dockerfile.php83
├── app/                  # 你的应用代码应该放在这里
│   ├── site1/
│   └── site2/
└── config/
└── nginx/            # Nginx 配置文件目录


### 2. 构建并启动环境

首次启动时，必须使用 `--build` 选项来构建包含所有扩展的 PHP 镜像。

```bash
docker-compose up -d --build