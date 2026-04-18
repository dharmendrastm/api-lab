# Allow direct file access in uploads directory (intentionally vulnerable)
Options -Indexes

<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^api/(.*)$ api/$1 [L]
</IfModule>

# PHP execution in uploads is already allowed by default (VULNERABLE - intentional for RCE lab)
