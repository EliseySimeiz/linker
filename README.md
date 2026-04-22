# Start

1. Освобождаем порт 8080
2. Если установлен make
```bash
make start
```
или скопировать в терминал: 

```bash
cp ./.env.dist ./.env
docker compose up -d
sleep 60
docker compose exec -it php sh -c "php yii migrate/up --interactive=0" 
```
Может упасть на неготовности БД, достаточно запустить еще раз
```bash
docker compose exec -it php sh -c "php yii migrate/up --interactive=0"
```