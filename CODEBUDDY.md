# CODEBUDDY.md

This file provides guidance to CodeBuddy Code when working with code in this repository.

## Project Overview

This is a Symfony 7.3 application running on RoadRunner, designed to serve both HTTP REST APIs and gRPC services. The application uses PHP 8.2+ and leverages RoadRunner's high-performance application server for handling concurrent requests.

## Architecture

### Directory Structure

- `app/src/Ports/` - HTTP REST API controllers (action classes with single responsibility)
- `app/src/Application/Dto/` - Data Transfer Objects used across the application
- `app/proto/` - Protocol Buffer definitions for gRPC services
- `app/generated/` - Auto-generated PHP classes from proto files
  - `app/generated/Grpc/` - Generated gRPC service interfaces and message classes
  - `app/generated/GPBMetadata/` - Generated metadata classes
- `app/config/` - Symfony configuration files
- `.docker/dev/` - Docker configuration for PHP-FPM and Nginx
- `k6/` - Performance testing scripts using k6

### Key Technologies

- **Symfony 7.3** - Web framework
- **RoadRunner** - High-performance PHP application server (via `baldinof/roadrunner-bundle`)
- **gRPC** - RPC framework using Protocol Buffers (via `spiral/roadrunner-grpc`)
- **Docker** - Containerization with PHP-FPM and Nginx services
- **k6** - Load testing tool

### Application Flow

1. Requests come through Nginx (port 8085) which proxies to PHP-FPM
2. RoadRunner handles both HTTP and gRPC traffic:
   - HTTP REST endpoints are in `app/src/Ports/` as controller actions
   - gRPC services listen on port 9001 (defined in `.rr.yaml`)
3. Controllers use Symfony's serializer for JSON responses
4. DTOs use Symfony serialization groups for controlling output

### RoadRunner Configuration

- Main config: `app/.rr.yaml`
- Dev config: `app/.rr.dev.yaml`
- RoadRunner executes `php public/index.php` as the entry point
- gRPC services defined in proto files are exposed via RoadRunner

## Common Commands

### Initial Setup
```bash
make init                    # Full initialization: stops containers, builds, starts, and installs dependencies
```

### Docker Operations
```bash
make build                   # Build Docker images
make up                      # Start containers in foreground
make up-d                    # Start containers in background (detached)
make down                    # Stop and remove containers, volumes, and orphans
make stop                    # Stop containers without removing them
```

### Development
```bash
make composer-install        # Install PHP dependencies via Composer
make cache-clear            # Clear Symfony application cache
make app-cs-fix             # Run code style fixer (if configured)
```

### Performance Testing
```bash
make stress-rr              # Run full k6 load test suite against RoadRunner endpoints
make stress-one             # Run single RoadRunner endpoint load test
```

These commands execute k6 tests with the dashboard UI available at `http://localhost:8027` and generate HTML reports.

### Direct Docker Commands
```bash
docker compose run --rm ap-php-fpm <command>    # Run any command in PHP-FPM container
docker compose run --rm ap-php-fpm php bin/console <symfony-command>    # Run Symfony console commands
```

## Protobuf/gRPC Workflow

1. Define services in `app/proto/*.proto`
2. Generate PHP classes using protoc compiler (typically via RoadRunner CLI tools)
3. Generated classes appear in:
   - `app/generated/Grpc/<ServiceName>/` - Service interfaces and messages
   - `app/generated/GPBMetadata/` - Metadata classes
4. These are autoloaded via composer.json PSR-4 definitions

## Network Configuration

- Docker network: `umo-local` (bridge mode)
- Network subnet: 192.168.223.0/26
- MTU: 1440
- HTTP exposed on: `localhost:8085`
- gRPC listens on: `0.0.0.0:9001` (internal)

## Development Notes

### Controller Pattern
Controllers follow the ADR (Action-Domain-Responder) pattern with single-action classes in `src/Ports/`. Each controller:
- Extends `AbstractController`
- Uses PHP 8 attributes for routing (`#[Route]`)
- Has a single `__invoke()` method
- Returns `JsonResponse` with serialized DTOs

### Serialization
DTOs use Symfony serialization groups (e.g., `comment:item`, `comment:new`) to control which fields are included in API responses.

### RoadRunner Kernel Reboot
The application is configured to reboot the kernel `on_exception` (see `app/config/packages/baldinof_road_runner.yaml`). Known safe exceptions like HTTP exceptions won't trigger a reboot.

### Xdebug
Xdebug is configured in the PHP-FPM container with:
- Server name: `adminPanel`
- Remote host: `host.docker.internal`

## Testing

Load tests are written in JavaScript using k6 and located in the `k6/` directory. Tests simulate concurrent users with ramping scenarios for different endpoints.
