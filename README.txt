myForum6 - Τοπικό PHP Forum Project (MySQL)

Οδηγίες γρήγορης εκκίνησης:

1. Ανέβασε τον φάκελο myForum6 στο XAMPP/htdocs ή στο web root σου.
2. Δημιούργησε τη βάση δεδομένων:
   - άνοιξε phpMyAdmin ή mysql client και τρέξε το init.sql (περιλαμβάνεται).
     (ή από command line: mysql -u root -p < init.sql)
3. Αν θες αρχικό admin user (admin / admin123):
   - Τρέξε από command line μέσα στο φάκελο: php create_admin.php
   - Αυτό θα δημιουργήσει τον χρήστη admin με κωδικό admin123
4. Το config.php είναι ρυθμισμένο για:
   host=localhost, user=root, password=(empty), database=forum_db
   -- ανάλογα άλλαξε τα credentials αν χρειαστεί.
5. Άνοιξε στο browser: http://localhost/myForum6/index.php

Σημαντικές παρατηρήσεις ασφάλειας:
- Χρησιμοποίησε ισχυρούς κωδικούς για τον admin σε παραγωγή.
- Πρόσθεσε CSRF protection και sanitization (π.χ. HTMLPurifier) για το περιεχόμενο TinyMCE.
- Αυτό είναι demo/πρωτότυπο, όχι έτοιμο για άμεση παραγωγή.
