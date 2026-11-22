# Test Matrix -- KursusKu

## Praktikum Pertemuan 13

**Nama:** Teja Lesmana Zuhri\
**Proyek:** KursusKu\
**Fokus pengujian:** Pencarian, filter status, pagination, dan
pemeliharaan parameter pencarian.

## A. Test Matrix

  --------------------------------------------------------------------------------------
             No. Skenario     Input/Kondisi      Hasil yang    Hasil Aktual  Status
                 Pengujian                       Diharapkan                  
  -------------- ------------ ------------------ ------------- ------------- -----------
               1 Pencarian    `xyz123tidakada`   Sistem        Sistem        Pass
                 tanpa hasil                     menampilkan   menampilkan 0 
                                                 empty state   Course dan    
                                                 dan informasi pesan data    
                                                 bahwa data    tidak         
                                                 tidak         ditemukan.    
                                                 ditemukan.                  

               2 Pencarian    `UI UX`            Sistem        Sistem        Pass
                 dengan satu                     menampilkan   menampilkan   
                 hasil                           Course yang   satu Course,  
                                                 sesuai dengan yaitu UI UX   
                                                 kata kunci.   Design.       

               3 Pagination   Semua Course       Maksimal 10   Terdapat 21   Pass
                 lebih dari                      Course        Course, 10    
                 10 data                         ditampilkan   data per      
                                                 per halaman   halaman, dan  
                                                 dan tersedia  3 halaman.    
                                                 navigasi                    
                                                 halaman.                    

               4 Pencarian    `UI UX`            Kata kunci    Pencarian     Pass
                 dengan kata                     yang          menggunakan   
                 kunci                           mengandung    kata kunci    
                 ber-spasi                       spasi dapat   `UI UX`       
                                                 diproses      berhasil.     
                                                 dengan benar.               

               5 Filter       Status Open,       Filter status Filter Open   Pass
                 status dan   kemudian halaman 2 tetap         tetap aktif   
                 pindah                          diterapkan    ketika        
                 halaman                         ketika        berpindah ke  
                                                 pengguna      halaman       
                                                 berpindah     kedua.        
                                                 halaman.                    
  --------------------------------------------------------------------------------------

**Ringkasan:** 5 dari 5 skenario yang dicatat berhasil dijalankan
(100%). Hasil ini hanya merujuk pada lima skenario di atas, bukan
keseluruhan pengujian aplikasi.

## B. AI Usage Log

Catatan berikut merangkum penggunaan AI sebagai alat bantu selama
pengerjaan. Implementasi pada proyek tetap diperiksa dan dijalankan oleh
mahasiswa, termasuk pengujian hasilnya.

  -----------------------------------------------------------------------------------------
                No. Masalah/Prompt   Bantuan AI            Keputusan     Alasan dan Hasil
                                                                         Pengujian
  ----------------- ---------------- --------------------- ------------- ------------------
                  1 Memahami         Memberikan arahan     Digunakan     Disesuaikan dengan
                    penerapan        mengenai alur         sebagai       struktur proyek
                    pencarian dan    pencarian dan filter  referensi.    KursusKu dan diuji
                    filter Course.   menggunakan parameter               melalui fitur
                                     request.                            pencarian serta
                                                                         filter.

                  2 Mempertahankan   Menyarankan           Diterapkan    Parameter
                    kata kunci dan   penggunaan            dan           pencarian/filter
                    filter saat      `withQueryString()`   diperiksa.    tetap terbawa saat
                    berpindah        pada pagination.                    berpindah halaman.
                    halaman.                                             

                  3 Menyusun         Membantu menyusun     Digunakan     Lima skenario pada
                    skenario         contoh kasus          sebagai acuan Test Matrix
                    pengujian fitur. pengujian pencarian   pengujian.    dijalankan dan
                                     dan pagination.                     hasil aktual
                                                                         dicatat.
  -----------------------------------------------------------------------------------------

**Catatan:** AI digunakan sebagai alat bantu untuk memperoleh arahan dan
menyusun dokumentasi. Setiap perubahan tetap diperiksa pada proyek dan
hasilnya diuji secara langsung.
