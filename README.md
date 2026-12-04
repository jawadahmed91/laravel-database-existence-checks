# Use an existence query for active workspace membership

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `ActiveMembership.php` to `app/Services/ActiveMembership.php`. Change its namespace to `App\Services` and import `App\Services\ActiveMembership` wherever you use it.
3. Use your workspace membership table or add `workspace_id`, `user_id`, and nullable `revoked_at`. Index the workspace and user fields.
4. Inject ActiveMembership into the service that needs to check assignment without loading rows. Apply any additional authorization conditions in your application policy.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $assigned = app(ActiveMembership::class)->exists($workspace->id, $user->id);
   ~~~

6. Remove or revoke a membership and verify the query reports false. Copy `ActiveMembershipTest.php` to `tests/Unit/ActiveMembershipTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ActiveMembershipTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
