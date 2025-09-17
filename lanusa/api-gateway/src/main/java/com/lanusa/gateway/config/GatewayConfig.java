package com.lanusa.gateway.config;

import org.springframework.cloud.gateway.route.RouteLocator;
import org.springframework.cloud.gateway.route.builder.RouteLocatorBuilder;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;

@Configuration
public class GatewayConfig {

    @Bean
    public RouteLocator customRouteLocator(RouteLocatorBuilder builder) {
        return builder.routes()
                // Health check route
                .route("health-check", r -> r
                        .path("/health")
                        .uri("http://localhost:8080/actuator/health"))
                
                // Circuit breaker pattern for inventory service
                .route("inventory-service-cb", r -> r
                        .path("/api/inventory/**")
                        .filters(f -> f
                                .circuitBreaker(config -> config
                                        .setName("inventory-cb")
                                        .setFallbackUri("forward:/fallback/inventory")
                                        .setRouteId("inventory-service"))
                                .retry(config -> config
                                        .setRetries(3)
                                        .setMethods(org.springframework.http.HttpMethod.GET)))
                        .uri("lb://inventory-service"))
                
                // Circuit breaker pattern for order service
                .route("order-service-cb", r -> r
                        .path("/api/orders/**")
                        .filters(f -> f
                                .circuitBreaker(config -> config
                                        .setName("order-cb")
                                        .setFallbackUri("forward:/fallback/order")
                                        .setRouteId("order-service"))
                                .retry(config -> config
                                        .setRetries(3)
                                        .setMethods(org.springframework.http.HttpMethod.GET)))
                        .uri("lb://order-service"))
                .build();
    }
}