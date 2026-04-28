[//]: # (todo)
how to run it in docker
run tests in docker

docker compose exec   -e APP_ENV=testing   -e DB_CONNECTION=sqlite   -e DB_DATABASE=:memory:   -e CACHE_STORE=array   -e SESSION_DRIVER=array   app ./vendor/bin/pest  --parallel

maybe how to run it local

docs

docker compose exec app php artisan scribe:generate
