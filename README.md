# Larastan - Laravel model caching issue example

This is an example repository to demostrate an issue with Larastan and Laravel model caching.

I've created a `Comment` model and a `CommentBuilder` custom builder, setting it using UseEloquentBuilder attribute.

You can run `composer stan` to see the error:

```
Call to an undefined method Illuminate\Database\Eloquent\Builder<App\Models\Comment>::postId()
```

If you comment out the `Cachable` trait from `Comment` model, the error disappears.

I've installed laravel/sail, so you can run the project using `./vendor/bin/sail up`
and then run `./vendor/bin/sail composer stan` to see the error.
