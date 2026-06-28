<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller

{
 public function index()
 {
 $articles = [ 'Article 1', 'Article 2', 'Article 3', 'Article 4', 'Article 5' ];
 return view('articles.index', ['articles' => $articles]);
 }
 public function show($id)
 {
 $articles = [ 'Article 1', 'Article 2', 'Article 3', 'Article 4', 'Article 5' ];
 $article = $articles[$id - 1] ?? 'Article non trouvé';
 return view('articles.show', ['article' => $article]); 
 }
 }

