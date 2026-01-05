<div>
    @props(['status'])

@php
    $classes = match($status) {
        'draft' => 'bg-secondary text-white', // Gris
        'submitted' => 'bg-primary text-white',  // Bleu
        'validated' => 'bg-success text-white',  // Vert
        'rejected' => 'bg-danger text-white',    // Rouge
        default => 'bg-dark text-white',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $classes]) }} style="padding: 0.5em 1em; border-radius: 0.25rem;">
    {{ ucfirst($status) }}
</span>
    <!-- Walk as if you are kissing the Earth with your feet. - Thich Nhat Hanh -->
</div>
