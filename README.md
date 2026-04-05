# Лабораторная работа №7: Асинхронная обработка данных через очереди сообщений (Kafka)

## 👩‍💻 Автор
ФИО: Телегин Степан Сергеевич

Группа: 2ПМ-3

---

## 📌 Описание задания
Основная идея: Изучение асинхронной обработки данных через брокер сообщений Apache Kafka и реализация producer/consumer в PHP.

**15 вариант:** Kafka

Результат доступен по адресу [http://localhost:8080](http://localhost:8080).

---

## ⚙️ Как запустить проект

1. Клонировать репозиторий:
   ```bash
   git clone https://github.com/Stepan-Telegin/kafka-lab
   cd kafka-lab
   ```

2. Запустить контейнеры:
   ```bash
   docker-compose up -d --build
   ```

3. Открыть в браузере:
   - Сайт: [http://localhost:8080](http://localhost:8080)

4. Запустить worker (обработчик сообщений):
   ```bash
   docker exec -it lab7_php php worker.php
   ```

---

## 📂 Содержимое проекта

```www/QueueManager.php``` — класс для работы с Kafka

```www/send.php``` — отправка сообщения в очередь Kafka (producer)

```www/worker.php``` — обработчик сообщений из очереди Kafka (consumer)

```www/index.php``` — главная страница с формой отправки сообщения

```www/composer.json``` — зависимости проекта

```Dockerfile``` — для PHP-FPM с Composer

```docker-compose.yml``` — сервисы PHP, Nginx, Kafka, Zookeeper

```nginx/default.conf``` — конфигурация Nginx

```screenshots_for_lab_7/``` — скриншоты для 7 лабораторной

---

## Работа с очередью сообщений

### Kafka (15 вариант)
- Публикация сообщений: `publish()` — отправляет данные в топик `lab7_topic`
- Потребление сообщений: `consume()` — читает сообщения из топика и вызывает callback
- Worker логирует обработанные сообщения в файл `processed_kafka.log`

---

## ✅ Результат
Настроены контейнеры Docker с Apache Kafka и Zookeeper. Реализован producer, отправляющий сообщения через веб-форму, и consumer, асинхронно обрабатывающий их в фоне. Обработанные сообщения сохраняются в лог-файл.
