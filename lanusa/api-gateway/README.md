# Lanusa API Gateway

This is the API Gateway service for the Lanusa Inventory Management System. It provides a single entry point for all client requests and handles routing, authentication, rate limiting, and load balancing.

## Features

- **Service Discovery**: Integrates with Eureka for service discovery
- **Load Balancing**: Distributes requests across multiple service instances
- **Authentication**: JWT-based authentication and authorization
- **Rate Limiting**: Redis-based rate limiting to prevent abuse
- **Circuit Breaker**: Fault tolerance with circuit breaker pattern
- **CORS Support**: Cross-origin resource sharing configuration
- **Health Monitoring**: Actuator endpoints for health checks and metrics

## Services Routed

- **User Service**: `/api/users/**` → `user-service`
- **Inventory Service**: `/api/inventory/**` → `inventory-service`
- **Order Service**: `/api/orders/**` → `order-service`
- **Notification Service**: `/api/notifications/**` → `notification-service`

## Configuration

### Application Properties

- **Port**: 8080
- **Eureka Server**: http://localhost:8761/eureka/
- **Redis**: localhost:6379
- **JWT Secret**: Configurable via `spring.security.jwt.secret`
- **JWT Expiration**: 24 hours (86400000 ms)

### Rate Limiting

- **User Service**: 10 requests/second, burst capacity 20
- **Inventory Service**: 20 requests/second, burst capacity 40
- **Order Service**: 15 requests/second, burst capacity 30

## Running the Application

### Prerequisites

- Java 17+
- Maven 3.6+
- Redis
- Eureka Server

### Local Development

```bash
# Start Redis
redis-server

# Start Eureka Server (if not using Docker)
java -jar eureka-server.jar

# Run the API Gateway
mvn spring-boot:run
```

### Docker

```bash
# Build and run with Docker Compose
docker-compose up --build
```

## API Endpoints

### Public Endpoints (No Authentication Required)

- `POST /api/users/register` - User registration
- `POST /api/users/login` - User login
- `GET /api/notifications/public/**` - Public notifications
- `GET /actuator/**` - Health and metrics endpoints

### Protected Endpoints (Authentication Required)

All other endpoints require a valid JWT token in the Authorization header:

```
Authorization: Bearer <jwt-token>
```

## Security

The API Gateway implements JWT-based authentication:

1. Client sends login request to `/api/users/login`
2. User service validates credentials and returns JWT token
3. Client includes JWT token in subsequent requests
4. Gateway validates token and forwards request to appropriate service
5. User information is added to request headers for downstream services

## Monitoring

Health check endpoint: `GET /actuator/health`

Metrics endpoint: `GET /actuator/metrics`

Prometheus metrics: `GET /actuator/prometheus`

## Circuit Breaker

The gateway implements circuit breaker pattern for fault tolerance:

- **Inventory Service**: Falls back to `/fallback/inventory` when service is down
- **Order Service**: Falls back to `/fallback/order` when service is down
- **Retry Logic**: Automatic retry for GET requests (3 attempts)

## Development

### Project Structure

```
src/main/java/com/lanusa/gateway/
├── config/          # Configuration classes
├── controller/      # REST controllers
├── security/        # Security and authentication
└── util/           # Utility classes
```

### Adding New Routes

To add a new service route, update the `application.yml` file:

```yaml
spring:
  cloud:
    gateway:
      routes:
        - id: new-service
          uri: lb://new-service
          predicates:
            - Path=/api/new/**
          filters:
            - StripPrefix=2
```