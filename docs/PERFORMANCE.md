# Performance Optimization Guide

This document outlines the performance optimization strategies implemented in the MoitKurs application and provides guidance on how to configure and maintain optimal performance.

## Table of Contents

1. [Overview](#overview)
2. [Caching Strategy](#caching-strategy)
3. [Database Optimization](#database-optimization)
4. [Image Optimization](#image-optimization)
5. [Asset Optimization](#asset-optimization)
6. [Response Optimization](#response-optimization)
7. [Monitoring and Profiling](#monitoring-and-profiling)
8. [Configuration](#configuration)
9. [Best Practices](#best-practices)

## Overview

The MoitKurs application implements multiple layers of performance optimization:

- **Multi-level Caching**: Redis-based caching with intelligent invalidation
- **Database Optimization**: Query optimization, connection pooling, and indexing
- **Asset Optimization**: Minification, compression, and CDN integration
- **Image Optimization**: Compression, resizing, and WebP conversion
- **Response Optimization**: GZIP compression and HTTP/2 support

## Caching Strategy

### Cache Layers

1. **Application Cache**: Redis-based caching for frequently accessed data
2. **Query Cache**: Database query result caching
3. **HTTP Cache**: Browser and proxy caching with proper headers
4. **CDN Cache**: Content Delivery Network for static assets

### Cache Implementation

The `CacheService` class provides centralized cache management:

```php
// Cache popular courses
$cacheService->cachePopularCourses($courses, CacheService::CACHE_DURATION_LONG);

// Get cached data with fallback
$courses = $cacheService->remember('popular:courses', 3600, function() {
    return Course::popular()->get();
});
```

### Cache Warming

Use the cache warmup command to preload frequently accessed data:

```bash
php artisan cache:warmup
php artisan cache:warmup --force  # Force refresh
```

### Cache Invalidation

Automatic cache invalidation is implemented for:
- Course updates → Invalidates course and popular courses cache
- User updates → Invalidates user-specific cache
- Category changes → Invalidates category cache

## Database Optimization

### Query Optimization

1. **Eager Loading**: Prevent N+1 queries
   ```php
   Course::with(['teacher', 'category', 'members'])->get();
   ```

2. **Query Chunking**: Process large datasets efficiently
   ```php
   Course::chunk(1000, function($courses) {
       // Process courses in batches
   });
   ```

3. **Index Usage**: Ensure proper database indexing
   ```sql
   CREATE INDEX idx_courses_status ON courses(status);
   CREATE INDEX idx_courses_category_id ON courses(category_id);
   ```

### Connection Pooling

Configure connection pooling in `.env`:
```env
DB_MIN_CONNECTIONS=5
DB_MAX_CONNECTIONS=20
```

## Image Optimization

### Automatic Optimization

The `OptimizeImages` middleware automatically:
- Adds caching headers (1 year cache)
- Generates ETags for better caching
- Adds security headers

### Image Processing

1. **Compression**: Reduce file size while maintaining quality
2. **Resizing**: Automatically resize large images
3. **WebP Conversion**: Convert to WebP format for better compression
4. **Lazy Loading**: Load images only when needed

### Configuration

```env
IMAGE_COMPRESSION=true
IMAGE_QUALITY=85
IMAGE_WEBP=true
IMAGE_LAZY_LOADING=true
```

## Asset Optimization

### CSS Optimization

- **Minification**: Remove whitespace and comments
- **Combination**: Combine multiple CSS files
- **Critical CSS**: Inline critical CSS for faster rendering

### JavaScript Optimization

- **Minification**: Compress JavaScript files
- **Combination**: Bundle multiple JS files
- **Deferred Loading**: Load non-critical JS asynchronously

### CDN Integration

Configure CDN for static assets:
```env
CDN_ENABLED=true
CDN_URL=https://cdn.example.com
```

## Response Optimization

### GZIP Compression

The `CompressResponse` middleware automatically compresses:
- HTML responses
- JSON API responses
- CSS and JavaScript files
- XML feeds

### HTTP Headers

Optimized headers for performance:
- `Cache-Control`: Proper caching directives
- `ETag`: Entity tags for cache validation
- `Vary`: Vary header for content negotiation
- `Content-Encoding`: Compression information

## Monitoring and Profiling

### Performance Monitoring

Enable performance monitoring:
```env
PERFORMANCE_MONITORING=true
SLOW_QUERY_THRESHOLD=1000
MEMORY_USAGE_THRESHOLD=80
```

### Key Metrics to Monitor

1. **Response Time**: Average response time per endpoint
2. **Database Queries**: Number and duration of queries
3. **Memory Usage**: Peak memory consumption
4. **Cache Hit Rate**: Percentage of cache hits vs misses
5. **Error Rate**: Application error frequency

### Profiling Tools

1. **Laravel Telescope**: Built-in profiling and debugging
2. **Blackfire**: Production profiling
3. **New Relic**: Application performance monitoring
4. **Redis Monitor**: Cache performance monitoring

## Configuration

### Environment Variables

Copy performance settings from `.env.performance`:

```bash
cp .env.performance .env.local
# Edit .env.local and merge with your .env file
```

### Key Configuration Files

1. `config/cache.php` - Cache configuration
2. `config/performance.php` - Performance settings
3. `config/database.php` - Database optimization
4. `config/filesystems.php` - File storage optimization

### Redis Configuration

For optimal performance, configure Redis:

```env
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_DB=0
REDIS_CACHE_DB=1
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

## Best Practices

### Development

1. **Profile Early**: Use profiling tools during development
2. **Optimize Queries**: Always use eager loading and proper indexing
3. **Cache Strategically**: Cache expensive operations and frequently accessed data
4. **Monitor Memory**: Keep track of memory usage in long-running processes

### Production

1. **Enable OpCache**: Use PHP OpCache for better performance
2. **Use Redis**: Configure Redis for caching and sessions
3. **CDN Integration**: Use a CDN for static assets
4. **Regular Monitoring**: Set up alerts for performance degradation

### Database

1. **Index Optimization**: Regularly analyze and optimize database indexes
2. **Query Analysis**: Monitor slow queries and optimize them
3. **Connection Pooling**: Use connection pooling for high-traffic applications
4. **Read Replicas**: Consider read replicas for read-heavy workloads

### Caching

1. **Cache Invalidation**: Implement proper cache invalidation strategies
2. **Cache Warming**: Warm up cache after deployments
3. **Cache Monitoring**: Monitor cache hit rates and memory usage
4. **Cache Sizing**: Properly size cache based on application needs

## Performance Checklist

### Before Deployment

- [ ] Enable OpCache
- [ ] Configure Redis caching
- [ ] Set up CDN for static assets
- [ ] Enable GZIP compression
- [ ] Optimize database indexes
- [ ] Configure proper cache headers
- [ ] Enable image optimization
- [ ] Set up performance monitoring

### Regular Maintenance

- [ ] Monitor cache hit rates
- [ ] Analyze slow queries
- [ ] Review memory usage
- [ ] Update performance configurations
- [ ] Clean up unused cache entries
- [ ] Optimize database tables
- [ ] Review and update indexes

## Troubleshooting

### Common Performance Issues

1. **High Memory Usage**
   - Check for memory leaks in long-running processes
   - Optimize database queries
   - Implement proper pagination

2. **Slow Database Queries**
   - Add missing indexes
   - Optimize query structure
   - Use eager loading to prevent N+1 queries

3. **Low Cache Hit Rate**
   - Review cache invalidation logic
   - Adjust cache TTL values
   - Implement cache warming

4. **High Response Times**
   - Enable response compression
   - Optimize asset loading
   - Use CDN for static content

### Performance Testing

Use these tools for performance testing:

1. **Apache Bench (ab)**: Basic load testing
2. **Artillery**: Modern load testing toolkit
3. **JMeter**: Comprehensive performance testing
4. **Lighthouse**: Web performance auditing

Example load test:
```bash
ab -n 1000 -c 10 http://localhost:8000/
```

## Conclusion

Performance optimization is an ongoing process. Regular monitoring, profiling, and optimization are essential for maintaining optimal application performance. Use the tools and strategies outlined in this guide to ensure your MoitKurs application performs efficiently under various load conditions.