# Book Images - COMPLETED ✓

**Changes:**
- ✓ Book model: added 'image' to $fillable
- ✓ Controller buku(): select includes 'image'
- ✓ buku.blade.php: card-img-top 250x350, placeholder with title chars or custom color
- ✓ books/index.blade.php: thumbnail 60x80 left of title
- ✓ Created public/img/books/ directory
- Run `php artisan tinker` then `App\Models\Book::find(1)->update(['image' => 'example.jpg'])` to test (upload files manually)

**Test:** /buku - see images/placeholders in cards/table. Upload JPG to public/img/books/, set in DB.

Features ready.
