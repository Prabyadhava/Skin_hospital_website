<x-fragments label="Treatments in pictures" :slides="$treatments->map(fn ($treatment) => [
    'image' => asset('images/photos/full/'.$treatment['image'].'.webp'),
    'tall' => asset('images/photos/full/'.$treatment['image'].'-tall.webp'),
    'alt' => $treatment['full_alt'],
    'title' => $treatment['name'],
    'text' => $treatment['description'],
    'href' => route('services').'#'.$treatment['service'],
    'link' => 'About '.$treatment['name'],
    'treatment' => $treatment['slug'],
])->all()" />
