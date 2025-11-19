<section class="page-header" style="background-image: url('{{ $bannerUrl }}')">
 <div class="cls-overlay">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @foreach ($breadcrumb as $crumb)
                    <li class="breadcrumb-item">
                        @if (isset($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="{{ isset($crumb['active'])?'active':'' }}">{{ $crumb['label'] }}</a>
                        @else
                            {{ $crumb['label'] }}
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
        <h1 class="cls-heading-pages">
        @if(isset($prison))
           <svg width="64" height="65" viewBox="0 0 64 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M31.5986 1.13818C48.7776 1.13839 62.6963 15.1839 62.6963 32.5005C62.6961 49.8169 48.7775 63.8616 31.5986 63.8618C14.4196 63.8618 0.500189 49.817 0.5 32.5005C0.5 15.1838 14.4195 1.13818 31.5986 1.13818Z" fill="#007BFF" fill-opacity="0.16" stroke="white"/>
                <ellipse cx="31.601" cy="32.7149" rx="22.1147" ry="22.3052" fill="#071B35"/>
                <path d="M35.8345 51.4165C39.3647 50.6042 42.5915 48.7927 45.1361 46.1951C47.6807 43.5975 49.4375 40.3216 50.2002 36.7523" stroke="white" stroke-width="0.304987"/>
                <path d="M13.0055 36.7551C13.7687 40.3241 15.5258 43.5996 18.0705 46.1967C20.6152 48.7938 23.842 50.6049 27.372 51.4169" stroke="white" stroke-width="0.304987"/>
                <path d="M27.3726 14.0024C23.9203 14.7965 20.7562 16.5465 18.2366 19.0553C15.7169 21.5642 13.9415 24.7324 13.11 28.2033" stroke="white" stroke-width="0.304987"/>
                <path d="M50.101 28.2282C49.2736 24.7538 47.5005 21.5813 44.9815 19.0682C42.4624 16.5552 39.2974 14.8015 35.8431 14.0049" stroke="white" stroke-width="0.304987"/>
                <mask id="path-7-inside-1_366_1648" fill="white">
                <path d="M25.9395 9.86719H37.2611V13.6741H25.9395V9.86719Z"/>
                </mask>
                <path d="M25.9395 9.86719H37.2611V13.6741H25.9395V9.86719Z" fill="white"/>
                <path d="M25.9395 9.86719V9.5622H25.6345V9.86719H25.9395ZM37.2611 9.86719H37.5661V9.5622H37.2611V9.86719ZM25.9395 10.1722H37.2611V9.5622H25.9395V10.1722ZM36.9561 9.86719V13.6741H37.5661V9.86719H36.9561ZM26.2444 13.6741V9.86719H25.6345V13.6741H26.2444Z" fill="white" mask="url(#path-7-inside-1_366_1648)"/>
                <mask id="path-9-inside-2_366_1648" fill="white">
                <path d="M25.9395 56.0264H37.2611V51.7436H25.9395V56.0264Z"/>
                </mask>
                <path d="M25.9395 56.0264H37.2611V51.7436H25.9395V56.0264Z" fill="white"/>
                <path d="M25.9395 56.0264V56.3314H25.6345V56.0264H25.9395ZM37.2611 56.0264H37.5661V56.3314H37.2611V56.0264ZM25.9395 55.7214H37.2611V56.3314H25.9395V55.7214ZM36.9561 56.0264V51.7436H37.5661V56.0264H36.9561ZM26.2444 51.7436V56.0264H25.6345V51.7436H26.2444Z" fill="white" mask="url(#path-9-inside-2_366_1648)"/>
                <mask id="path-11-inside-3_366_1648" fill="white">
                <path d="M54.7188 38.1816V26.7608H50.4731V38.1816H54.7188Z"/>
                </mask>
                <path d="M54.7188 38.1816V26.7608H50.4731V38.1816H54.7188Z" fill="white"/>
                <path d="M54.7188 38.1816H55.0237V38.4866H54.7188V38.1816ZM54.7188 26.7608V26.4558H55.0237V26.7608H54.7188ZM54.4138 38.1816V26.7608H55.0237V38.1816H54.4138ZM54.7188 27.0658H50.4731V26.4558H54.7188V27.0658ZM50.4731 37.8767H54.7188V38.4866H50.4731V37.8767Z" fill="white" mask="url(#path-11-inside-3_366_1648)"/>
                <mask id="path-13-inside-4_366_1648" fill="white">
                <path d="M8.48438 38.1816V26.7608H12.73V38.1816H8.48438Z"/>
                </mask>
                <path d="M8.48438 38.1816V26.7608H12.73V38.1816H8.48438Z" fill="white"/>
                <path d="M8.48438 38.1816H8.17939V38.4866H8.48438V38.1816ZM8.48438 26.7608V26.4558H8.17939V26.7608H8.48438ZM8.78936 38.1816V26.7608H8.17939V38.1816H8.78936ZM8.48438 27.0658H12.73V26.4558H8.48438V27.0658ZM12.73 37.8767H8.48438V38.4866H12.73V37.8767Z" fill="white" mask="url(#path-13-inside-4_366_1648)"/>
                <ellipse cx="31.5997" cy="32.5011" rx="19.7189" ry="19.8888" fill="white"/>
                <ellipse cx="31.6035" cy="32.4986" rx="7.47853" ry="7.54403" fill="#08090E"/>
                </svg>


        @endif

         {{ $title }}
        </h1>
        <p class="cls-content-pages">{{ $description }}</p>
    </div>
</div>
</section>