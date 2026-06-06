$(document).ready(function() {
    // Smooth fade in for cards
    $('.meme-card').hide().fadeIn(1000);

    // Simple interaction
    $('.meme-card img').on('click', function() {
        const title = $(this).siblings('h3').text();
        alert("You are viewing: " + title);
    });
});

$(document).ready(function() {
    // Interactivity: Flash the like button when clicked
    $('.like-btn').on('mousedown', function() {
        $(this).css('transform', 'scale(1.3)');
    }).on('mouseup', function() {
        $(this).css('transform', 'scale(1)');
    });

    // Confirmation for admin deletions
    $('.delete-link').on('click', function() {
        return confirm("Are you sure you want to permanently delete this meme?");
    });
});