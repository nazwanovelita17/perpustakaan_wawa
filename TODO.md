# TODO List - COMPLETED

✅ **Loan Date Validation:**
- ✓ Added min date & now() to peminjaman.blade.php
- ✓ Added 'after_or_equal:today' validation in storePinjam

✅ **Loan Invoice Printing:**
- ✓ Added route /loans/{loan}/invoice
- ✓ Added invoice() method in SimpleLoanController (auth check, load book)
- ✓ Added print button in loans/index.blade.php aksi column (all users/admins)
- ✓ Created invoice.blade.php (print-friendly, Perpustakaan Wawa header, details, CSS print media)

**Features complete. Test: loans index -> print opens new tab -> Ctrl+P.**

