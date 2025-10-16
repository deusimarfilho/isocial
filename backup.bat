cd c:\xampp\mysql\bin
mysqldump -u root --database isocial > c:\xampp\htdocs\isocial\backup_%date:~0,2%_%date:~3,2%_%date:~6,10%.sql
