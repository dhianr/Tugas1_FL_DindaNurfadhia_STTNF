<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    private $books = [
        [
            'title' => 'Pulang',
            'description'=> 'Petualangan seorang pemuda yang kembali ke desa kelahirannya.',
            'price'=> '80000',
            'stock'=> '15',
            'cover_photo'=> 'pulang.jpg',
            'genre_id'=> '1',
            'author_id'=> '1'
        ],
        [
            'title' => 'Sebuah Seni untuk Bersikap Bodo Amat',
            'description'=> 'Buku yang membahas tentang kehidupan dan filosofi hidup seseorang.',
            'price'=> '68000',
            'stock'=> '3',
            'cover_photo'=> 'seni_bodoamat.jpg',
            'genre_id'=> '2',
            'author_id'=> '2'
        ],
        [
            'title' => 'Naruto',
            'description'=> 'Buku yang membahas tentang kehidupan seorang ninja',
            'price'=> '30000',
            'stock'=> '55',
            'cover_photo'=> 'naruto.jpg',
            'genre_id'=> '3',
            'author_id'=> '3'
        ]
    ];

    public function getBooks(){
        return $this->books;
    }
}
