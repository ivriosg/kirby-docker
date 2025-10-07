# 🚀 Kirby + Docker — Plantilla base para desarrollo y colaboración

Este proyecto es una plantilla mínima lista para usar **Kirby CMS** dentro de **Docker**.  
Está configurada para funcionar desde cero, con el Panel (`/panel`) operativo y lista para crear plantillas personalizadas o compartir con tu equipo.

---

## 🧩 Requisitos

- Docker Desktop instalado  
- Git (opcional, si quieres versionar el proyecto)

---

## ⚙️ Instalación rápida

1. **Clonar o descargar** este proyecto:
   ```bash
   git clone <tu-repo-o-carpeta>
   cd kirby-docker
   ```

2. **Construir e iniciar los contenedores:**
   ```bash
   docker compose up -d --build
   ```

3. **Instalar Kirby (Plainkit):**
   ```bash
   docker compose exec php sh -lc "cd /var/www && composer create-project getkirby/plainkit app"
   ```

4. **Crear el archivo público principal:**
   ```bash
   docker compose exec php sh -lc "\
     mkdir -p app/public && \
     printf '%s\n' '<?php' 'require __DIR__ . "/../kirby/bootstrap.php";' 'echo (new Kirby)->render();' > app/public/index.php"
   ```

5. **Configurar Kirby:**
   Crea `app/site/config/config.php` con:
   ```php
   <?php
   return [
     'debug' => true,
     'url'   => 'http://localhost:8080',
     'panel' => [
       'slug'    => 'panel',
       'install' => true, // quítalo tras crear tu primer usuario
     ],
   ];
   ```

6. **Dar permisos (para desarrollo):**
   ```bash
   docker compose exec php sh -lc "\
     mkdir -p app/public/media app/site/accounts app/site/sessions && \
     chmod -R 775 app/public/media app/content app/site/accounts app/site/sessions"
   ```

7. **Reiniciar servicios:**
   ```bash
   docker compose restart
   ```

---

## 🌐 Acceso

- Sitio: [http://localhost:8080](http://localhost:8080)  
- Panel: [http://localhost:8080/panel](http://localhost:8080/panel)  
  *(primera vez: `/panel/installation`)*

---

## 🧱 Estructura del proyecto

```
kirby-docker/
├─ docker/
│  └─ nginx.conf
├─ docker-compose.yml
├─ Dockerfile
└─ app/
   ├─ kirby/               ← core del CMS
   │  └─ panel/dist/       ← assets del panel (JS, CSS, imágenes)
   ├─ public/              ← raíz pública del sitio
   │  ├─ index.php
   │  └─ media/
   ├─ site/                ← plantillas, snippets, configuración
   │  └─ config/config.php
   ├─ content/             ← contenido de páginas
   ├─ vendor/              ← dependencias (opcional)
   └─ composer.json
```

---

## 🧩 Configuración de Nginx (solución final)

Archivo: `docker/nginx.conf`

```nginx
server {
  listen 80;
  server_name localhost;

  root /var/www/app/public;
  index index.php;

  # Rutas Kirby
  location / {
    try_files $uri $uri/ /index.php?$query_string;
  }

  # ✅ Sirve los assets del Panel directamente desde app/kirby/panel/dist
  location ~* ^/media/panel/[^/]+/(js|css|img|fonts)/(.*)$ {
    alias /var/www/app/kirby/panel/dist/$1/$2;
    access_log off;
    expires 30d;
  }
  location ~* ^/media/panel/[^/]+/favicon\.(png|svg|ico)$ {
    alias /var/www/app/kirby/panel/dist/favicon.$1;
    access_log off;
    expires 30d;
  }

  # PHP-FPM
  location ~ \.php$ {
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_pass php:9000;
  }

  # Seguridad
  location ~ /\.(git|env|htaccess) { deny all; }
}
```

> 💡 Este ajuste evita los errores 404 del panel sirviendo los archivos directamente desde la carpeta del core (`app/kirby/panel/dist`).

---

## ✨ Personalización rápida

- Plantillas → `app/site/templates/`
- Snippets → `app/site/snippets/`
- CSS / JS → `app/public/css/` y `app/public/js/`
- Contenido → `app/content/`

---

## 🧰 Comandos útiles

| Acción                   | Comando                      |
|--------------------------|------------------------------|
| Iniciar contenedores     | `docker compose up -d`       |
| Detener contenedores     | `docker compose down`        |
| Ver logs                 | `docker compose logs -f`     |
| Entrar al contenedor PHP | `docker compose exec php sh` |
| Reiniciar todo           | `docker compose restart`     |

---

## ✅ Recomendaciones finales

- Después de crear el usuario del panel, quita `'install' => true` del `config.php`.  
- Mantén los permisos de `app/public/media` y `app/content` en `775`.  
- No subas `app/public/media` ni `app/site/accounts` a Git.  
- Si compartes este proyecto, cada colaborador solo necesita ejecutar:
  ```bash
  docker compose up -d
  open http://localhost:8080
  ```

---

**Desarrollado por:** Iván Ríos  
**Propósito:** Base para desarrollo y pruebas de plantillas Kirby CMS en entornos Docker.  
**Versión estable:** ✅ Confirmada funcional el 6 de octubre de 2025.
