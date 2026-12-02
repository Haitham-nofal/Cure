# Cure

Doctor booking platform REST API built with Laravel, with a Filament dashboard for doctors.
Built in a backend team coordinating with a frontend team through feature branches and reviewed pull requests.

## Features

- Home APIs: specialties, top-rated doctors, patient reviews
- Nearby doctors search using the Haversine formula (distance in km), with a fallback to top rating when no location is sent
- Real-time patient and doctor chat: conversations list, paginated messages, media attachments, message deletion, live delivery through Laravel broadcasting on private channels
- Filament doctor panel: patient ratings page (rating, comment, date) and new-booking notifications with a pending badge
- Consistent JSON responses through API Resources and a shared response trait
- Form Request validation

## Tech stack

PHP 8.3, Laravel, MySQL, Filament, Laravel Reverb (WebSockets), Laravel Sanctum, JWT auth, Laravel Scout

## My contributions

- Home and nearby-doctors APIs (Haversine distance query, rating sort, API Resources, validation)
- Chat API: send and fetch messages, conversations, broadcasting event, private channel authorization
- Filament doctor ratings page
- Booking notification and pending badge logic

## Setup

```bash
git clone <repo-url> cure
cd cure
composer install
cp .env.example .env
php artisan key:generate
# set DB_* in .env, then:
php artisan migrate --seed
php artisan serve
```

For real-time chat, set the Reverb and broadcasting variables in `.env`, then run:

```bash
php artisan reverb:start
php artisan queue:work
```

## API overview

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | /specialties | List specialties |
| GET | /doctors-nearby | Nearby doctors (latitude, longitude) |
| GET | /doctors-top-rated | Top-rated doctors |
| GET | /reviews | Latest patient reviews |
| GET | /conversations | Conversations of the current user |
| GET | /conversations/{conversation}/messages | Paginated messages |
| POST | /conversations/{conversation}/messages | Send a message |
| DELETE | /messages/{message} | Delete own message |

Routes are in `routes/api.php`; check there for the exact prefix and auth middleware.

## Notes

- Payment-method, FAQ and policy endpoints are simple CRUD and are not the focus of this project.
