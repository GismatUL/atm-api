# ATM İdarəetmə API

Laravel 11
## Tələblər

- PHP 8.2+
- Composer
- MySQL

## Quraşdırma

```bash
git clone <repo-url>
cd proweb-atm-api

composer install

cp .env.example .env
php artisan key:generate
```

`.env` faylında verilənlər bazası məlumatlarını daxil edin:

```
DB_DATABASE=proweb_atm
DB_USERNAME=root
DB_PASSWORD=
```

Migrasiyanı işə salın və verilənlər bazasını doldurun:

```bash
php artisan migrate --seed
```

Development serveri başladın:

```bash
php artisan serve
```

## Test İstifadəçiləri

| Rol   | E-poçt              | Şifrə    |
|-------|---------------------|----------|
| Admin | admin@example.com   | password |
| İstifadəçi | test@example.com | password |

## API Endpointləri

| Metod  | Endpoint               | Auth  | Təsvir                          |
|--------|------------------------|-------|---------------------------------|
| POST   | /api/auth/login        | Xeyr  | Daxil ol və token al            |
| POST   | /api/auth/logout       | Bəli  | Çıxış et                        |
| GET    | /api/accounts          | Bəli  | Hesabların siyahısı             |
| GET    | /api/accounts/{id}     | Bəli  | Hesab məlumatları               |
| POST   | /api/withdraw          | Bəli  | Pul çıxarışı                    |
| GET    | /api/transactions      | Bəli  | Əməliyyatların siyahısı         |
| DELETE | /api/transactions/{id} | Admin | Əməliyyatı sil                  |
| GET    | /api/audit-trails      | Admin | Audit jurnalı                   |

### Pul Çıxarışı Sorğusu

```json
{
    "account_id": 1,
    "amount": 250,
    "idempotency_key": "unikal-açar-123"
}
```

`idempotency_key` məcburi deyil — verilmədikdə avtomatik yaradılır. Eyni açarla təkrar sorğu göndərildikdə əməliyyat yenidən icra edilmədən orijinal cavab qaytarılır.

## Testlərin İşə Salınması

```bash
php artisan test
```
