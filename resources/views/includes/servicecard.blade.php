<div class="post-card-container cls-services-element">
    <div class="post-card-image-wrapper">
        <a href="#">
            <img src="{{ $image }}" alt="Post image" class="post-card-image">
            
        </a>
    </div>

    <div class="post-card-content">
        
        <h5 class="post-card-title">

        <a href="#">
            {{ $title }}
        </a>
        </h5>

        <p class="post-card-description">

        <a href="#">
            <?php echo $description; ?>
        </a>

        <a class="cls-readmore-bn">READ MORE <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.4004 6.90051L21.4704 12.9705L15.4004 19.0405" stroke="#545D6C" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M4.4707 12.9705L21.3007 12.9705" stroke="#545D6C" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
        </p>
    </div>
</div>
