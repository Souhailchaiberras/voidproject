<?php


require __DIR__ . '/../vendor/autoload.php';

use App\Models\Comment;
use Illuminate\Support\Facades\App;


$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "== Test XSS dans les commentaires ==\n";

// Supprime le commentaire test s'il existe
$existing = Comment::where('content', 'like', '%<script>%')->get();
foreach ($existing as $c) {
    $c->delete();
    echo "Ancien commentaire malveillant supprimé.\n";
}

$comment = Comment::create([
    'article_id' => 1,   
    'user_id' => 1,     
    'content' => '<script>alert("XSS")</script>'
]);

echo "Commentaire créé : " . $comment->content . "\n";


if (strpos($comment->content, '<') === false && strpos($comment->content, '>') === false) {
    echo "✅ Test réussi : le contenu est échappé.\n";
} else {
    echo "❌ Test échoué : le contenu n'est pas échappé !\n";
}
