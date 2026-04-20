FROM wordpress:6.9.4

# PHPのアップロードサイズ上限を100MBに設定
RUN echo "upload_max_filesize = 100M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/uploads.ini

# その他の推奨設定
RUN echo "docker-php-ext-install pdo pdo_mysql" && \
    echo "docker-php-ext-enable pdo pdo_mysql"