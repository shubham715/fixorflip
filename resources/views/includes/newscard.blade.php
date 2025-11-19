<div class="post-card-container">
    <div class="post-card-image-wrapper">
        <a href="{{  $slug }}">
            <img src="{{ $image }}" alt="Post image" class="post-card-image">
            <div class="post-card-label">
                {{ $label }} 
            </div>
        </a>
    </div>

    <div class="post-card-content">
        <div class="post-card-meta-wrapper d-flex justify-content-between align-items-center flex-wrap">
            <p class="post-card-meta m-0">
                {{ date("F j,Y", strtotime($date)) }} - {{ $read_time }} min. Read only
            </p>

            <div class="post-card-icons d-flex"> 
                <?php /*
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($slug) }}" class="post-card-icon me-1" title="Share on Facebook" target="_blank">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_528_1401)">
                    <path d="M7.29297 10.4167V14.5833H10.418V21.875H14.5846V14.5833H17.7096L18.7513 10.4167H14.5846V8.33333C14.5846 8.05707 14.6944 7.79211 14.8897 7.59676C15.0851 7.40141 15.35 7.29167 15.6263 7.29167H18.7513V3.125H15.6263C14.245 3.125 12.9202 3.67373 11.9435 4.65049C10.9667 5.62724 10.418 6.952 10.418 8.33333V10.4167H7.29297Z" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_528_1401">
                    <rect width="25" height="25" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>

                </a>
                <a href="https://wa.me/?text={{ urlencode($slug) }}"  class="post-card-icon me-1" title="Share on WhatsApp">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_528_1405)">
                    <path d="M3.125 21.875L4.84375 17.9167C3.52882 16.0501 2.94028 13.7677 3.18859 11.498C3.4369 9.22831 4.50498 7.12723 6.1924 5.58908C7.87982 4.05094 10.0706 3.18147 12.3535 3.14385C14.6365 3.10623 16.8547 3.90305 18.5919 5.38476C20.329 6.86647 21.4658 8.93122 21.7887 11.1915C22.1117 13.4518 21.5987 15.7523 20.3459 17.6612C19.0932 19.5701 17.1869 20.9563 14.9848 21.5595C12.7826 22.1627 10.4361 21.9415 8.38542 20.9375L3.125 21.875" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9.375 10.4167C9.375 10.5549 9.42987 10.6874 9.52755 10.785C9.62522 10.8827 9.7577 10.9376 9.89583 10.9376C10.034 10.9376 10.1664 10.8827 10.2641 10.785C10.3618 10.6874 10.4167 10.5549 10.4167 10.4167V9.37508C10.4167 9.23695 10.3618 9.10447 10.2641 9.0068C10.1664 8.90912 10.034 8.85425 9.89583 8.85425C9.7577 8.85425 9.62522 8.90912 9.52755 9.0068C9.42987 9.10447 9.375 9.23695 9.375 9.37508V10.4167ZM9.375 10.4167C9.375 11.7981 9.92373 13.1228 10.9005 14.0996C11.8772 15.0763 13.202 15.6251 14.5833 15.6251H15.625C15.7631 15.6251 15.8956 15.5702 15.9933 15.4725C16.091 15.3749 16.1458 15.2424 16.1458 15.1042C16.1458 14.9661 16.091 14.8336 15.9933 14.736C15.8956 14.6383 15.7631 14.5834 15.625 14.5834H14.5833C14.4452 14.5834 14.3127 14.6383 14.215 14.736C14.1174 14.8336 14.0625 14.9661 14.0625 15.1042C14.0625 15.2424 14.1174 15.3749 14.215 15.4725C14.3127 15.5702 14.4452 15.6251 14.5833 15.6251" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_528_1405">
                    <rect width="25" height="25" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>

                </a> */ ?>
                <a href="#" class="post-card-icon cls-copylink" title="Copy Link" data-url="{{ $slug }}">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_528_1410)">
                    <path d="M10.418 14.5833C10.7574 14.9298 11.1626 15.205 11.6098 15.3929C12.0569 15.5808 12.5371 15.6776 13.0221 15.6776C13.5072 15.6776 13.9873 15.5808 14.4345 15.3929C14.8817 15.205 15.2868 14.9298 15.6263 14.5833L19.793 10.4167C20.4836 9.72599 20.8716 8.78924 20.8716 7.81249C20.8716 6.83574 20.4836 5.89899 19.793 5.20832C19.1023 4.51765 18.1656 4.12964 17.1888 4.12964C16.212 4.12964 15.2753 4.51765 14.5846 5.20832L14.0638 5.72915" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14.5826 10.4165C14.2431 10.0701 13.838 9.79485 13.3908 9.60695C12.9436 9.41905 12.4635 9.32227 11.9784 9.32227C11.4934 9.32227 11.0132 9.41905 10.5661 9.60695C10.1189 9.79485 9.71371 10.0701 9.37425 10.4165L5.20759 14.5832C4.51692 15.2739 4.12891 16.2106 4.12891 17.1874C4.12891 18.1641 4.51692 19.1009 5.20759 19.7915C5.89826 20.4822 6.835 20.8702 7.81175 20.8702C8.78851 20.8702 9.72525 20.4822 10.4159 19.7915L10.9368 19.2707" stroke="#007BFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_528_1410">
                    <rect width="25" height="25" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>

                </a>
            </div>
        </div>

        <h5 class="post-card-title">

        <a href="{{ $slug }}">
            {{ $title }}
        </a>
        </h5>

        <p class="post-card-description">

        <a href="{{ $slug  }}">
            {{ $description }}
        </a>
        </p>
    </div>
</div>



