-- SOAL 1
-- 1. Tampilkan user role operator.
SELECT * 
FROM users 
WHERE role = 'operator';


-- 2. Hitung total kehadiran tiap user.
SELECT 
    u.id, 
    u.name, 
    COUNT(a.id) AS total_kehadiran
FROM users u
LEFT JOIN absensi a ON u.id = a.user_id AND a.status = 'H'
GROUP BY u.id, u.name;


-- 3. Tampilkan user tidak pernah memiliki absensi hadir.
SELECT * 
FROM users 
WHERE id NOT IN (
    SELECT user_id 
    FROM absensi 
    WHERE status = 'H'
);

-- SOAL 2
-- Rekap absensi per user
SELECT 
    u.id,
    u.name,
    SUM(CASE WHEN a.status = 'H' THEN 1 ELSE 0 END) AS jumlah_hadir,
    SUM(CASE WHEN a.status = 'I' THEN 1 ELSE 0 END) AS jumlah_izin,
    SUM(CASE WHEN a.status = 'TK' THEN 1 ELSE 0 END) AS jumlah_tanpa_keterangan
FROM users u
LEFT JOIN absensi a ON u.id = a.user_id
GROUP BY u.id, u.name;