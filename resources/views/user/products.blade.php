<style>
    /* Tab Header Horizontal Scroll */
    .tab-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      margin-bottom: 30px;
    }
    
    .tab-header .nav-tabs {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      overflow-y: hidden;
      scroll-behavior: smooth;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: thin;
      scrollbar-color: #3BB77E #f0f0f0;
      border-bottom: 2px solid #ececec;
      margin-bottom: 0;
      flex: 1;
      position: relative;
    }
    
    /* Custom Scrollbar for Webkit Browsers */
    .tab-header .nav-tabs::-webkit-scrollbar {
      height: 6px;
    }
    
    .tab-header .nav-tabs::-webkit-scrollbar-track {
      background: #f0f0f0;
      border-radius: 10px;
    }
    
    .tab-header .nav-tabs::-webkit-scrollbar-thumb {
      background: #3BB77E;
      border-radius: 10px;
      transition: background 0.3s ease;
    }
    
    .tab-header .nav-tabs::-webkit-scrollbar-thumb:hover {
      background: #29a56c;
    }
    
    /* Prevent tabs from wrapping */
    .tab-header .nav-tabs .nav-item {
      flex-shrink: 0;
      white-space: nowrap;
    }
    
    .tab-header .nav-tabs .nav-link {
      padding: 12px 20px;
      font-family: "Spartan", sans-serif;
      font-size: 14px;
      font-weight: 600;
      color: #253D4E;
      border: none;
      border-bottom: 3px solid transparent;
      background: transparent;
      transition: all 0.3s ease;
      white-space: nowrap;
    }
    
    .tab-header .nav-tabs .nav-link:hover {
      color: #3BB77E;
      border-bottom-color: #3BB77E;
    }
    
    .tab-header .nav-tabs .nav-link.active {
      color: #3BB77E;
      border-bottom-color: #3BB77E;
      background: transparent;
    }
    
    /* Scroll Shadow Indicators */
    .tab-header::before,
    .tab-header::after {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      width: 40px;
      z-index: 2;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .tab-header::before {
      left: 0;
      background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    }
    
    .tab-header::after {
      right: 100px; /* Adjust based on "View More" button width */
      background: linear-gradient(to left, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    }
    
    .tab-header.scrollable::before,
    .tab-header.scrollable::after {
      opacity: 1;
    }
    
    /* View More Button */
    .tab-header .view-more {
      font-family: "Spartan", sans-serif;
      font-size: 13px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 5px;
      color: #3BB77E;
      text-decoration: none;
      padding: 10px 15px;
      border: 2px solid #3BB77E;
      border-radius: 5px;
      margin-left: 15px;
      transition: all 0.3s ease;
      flex-shrink: 0;
    }
    
    .tab-header .view-more:hover {
      background: #3BB77E;
      color: #fff;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
      .tab-header {
        flex-direction: column;
        align-items: stretch;
      }
    
      .tab-header .nav-tabs {
        margin-bottom: 15px;
      }
    
      .tab-header .view-more {
        margin-left: 0;
        justify-content: center;
      }
    
      .tab-header::after {
        right: 0;
      }
    }
    
    /* Smooth Scroll Buttons (Optional) */
    .tab-scroll-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 35px;
      height: 35px;
      background: #fff;
      border: 2px solid #3BB77E;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 3;
      transition: all 0.3s ease;
      opacity: 0;
      visibility: hidden;
    }
    
    .tab-scroll-btn.show {
      opacity: 1;
      visibility: visible;
    }
    
    .tab-scroll-btn:hover {
      background: #3BB77E;
      color: #fff;
    }
    
    .tab-scroll-btn.left {
      left: 0;
    }
    
    .tab-scroll-btn.right {
      right: 100px;
    }
    
    @media (max-width: 768px) {
      .tab-scroll-btn.right {
        right: 0;
      }
    }
    </style>
    
    <section class="product-tabs section-padding position-relative wow fadeIn animated">
        <div class="bg-square"></div>
        <div class="container">
            <div class="tab-header" id="tabHeader">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one" aria-selected="true">Tous</button>
                    </li>
    
                    @foreach($categories as $category)
                        @php
                            $categoryProductCount = $products->where('category', $category->category_name)->count();
                        @endphp
                        @if($categoryProductCount > 0)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="nav-tab-{{$category->id}}" data-bs-toggle="tab" data-bs-target="#tab-{{$category->id}}" type="button" role="tab" aria-controls="tab-{{$category->id}}" aria-selected="false">
                                    {{$category->category_name}}
                                    <span class="badge bg-success">{{$categoryProductCount}}</span>
                                </button>
                            </li>
                        @endif
                    @endforeach
                </ul>
    
                <a href="{{route('user.shop')}}" class="view-more d-none d-md-flex">Voir plus<i class="fi-rs-angle-double-small-right"></i></a>
            </div>
    
            <div class="tab-content wow fadeIn animated" id="myTabContent">
                <!-- Onglet Tous les produits -->
                <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                    <div class="row product-grid-4">
                        @forelse ($products as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6 col-6">
                            <div class="product-cart-wrap mb-30">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="{{url('product_details', $product->id)}}">
                                            <img class="default-img" src="{{ asset('products_images/'.$product->image) }}" alt="{{$product->title}}">
                                            <img class="hover-img" src="{{ asset('products_images/'.$product->image) }}" alt="{{$product->title}}">
                                        </a>
                                    </div>
                                    <div class="product-action-1">
                                        <a aria-label="Voir les détails" href="{{url('product_details', $product->id)}}" class="action-btn hover-up"><i class="fi-rs-eye"></i></a>
                                    </div>
                                    <div class="product-badges product-badges-position product-badges-mrg">
                                        @if($product->quantity > 0)
                                            <span class="hot">En stock</span>
                                        @else
                                            <span class="sale">Rupture de stock</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="product-category">
                                        <a href="#">{{$product->category}}</a>
                                    </div>
                                    <h2><a href="{{url('product_details', $product->id)}}">{{$product->title}}</a></h2>
                                    <div class="product-price">
                                        <span>${{number_format($product->discount_price, 2)}}</span>
                                        @if($product->price > $product->discount_price)
                                            <span class="old-price">${{number_format($product->price, 2)}}</span>
                                        @endif
                                    </div>
                                    <div class="product-action-1 show">
                                        <a href="{{url('product_details', $product->id)}}" aria-label="Voir les détails" class="action-btn hover-up"><i class="fi-rs-shopping-bag-add"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                            <div class="col-12 text-center">
                                <p>Aucun produit disponible</p>
                            </div>
                        @endforelse
                    </div>
                </div>
    
                <!-- Onglets par catégorie -->
                @foreach($categories as $category)
                    @php
                        $categoryProducts = $products->where('category', $category->category_name);
                    @endphp
                    @if($categoryProducts->count() > 0)
                        <div class="tab-pane fade" id="tab-{{$category->id}}" role="tabpanel" aria-labelledby="tab-{{$category->id}}">
                            <div class="row product-grid-4">
                                @foreach ($categoryProducts as $product)
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6 col-6">
                                        <div class="product-cart-wrap mb-30">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="{{url('product_details', $product->id)}}">
                                                        <img class="default-img" src="{{ asset('products_images/'.$product->image) }}" alt="{{$product->title}}">
                                                        <img class="hover-img" src="{{ asset('products_images/'.$product->image) }}" alt="{{$product->title}}">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Voir les détails" href="{{url('product_details', $product->id)}}" class="action-btn hover-up"><i class="fi-rs-eye"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Nouveau</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="#">{{$product->category}}</a>
                                                </div>
                                                <h2><a href="{{url('product_details', $product->id)}}">{{$product->title}}</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span><span>90%</span></span>
                                                </div>
                                                <div class="product-price">
                                                    <span>${{number_format($product->discount_price, 2)}}</span>
                                                    <span class="old-price">${{number_format($product->price, 2)}}</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a href="{{url('product_details', $product->id)}}" aria-label="Ajouter au panier" class="action-btn hover-up"><i class="fi-rs-shopping-bag-add"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabsContainer = document.getElementById('myTab');
        const tabHeader = document.getElementById('tabHeader');
        const scrollLeftBtn = document.getElementById('scrollLeft');
        const scrollRightBtn = document.getElementById('scrollRight');
    
        // Check if tabs need scrolling
        function checkScroll() {
            if (tabsContainer) {
                const hasScroll = tabsContainer.scrollWidth > tabsContainer.clientWidth;
    
                if (hasScroll) {
                    tabHeader.classList.add('scrollable');
                    if (scrollLeftBtn) scrollLeftBtn.style.display = 'flex';
                    if (scrollRightBtn) scrollRightBtn.style.display = 'flex';
                } else {
                    tabHeader.classList.remove('scrollable');
                    if (scrollLeftBtn) scrollLeftBtn.style.display = 'none';
                    if (scrollRightBtn) scrollRightBtn.style.display = 'none';
                }
    
                // Update button visibility based on scroll position
                updateScrollButtons();
            }
        }
    
        // Update scroll button states
        function updateScrollButtons() {
            if (!tabsContainer || !scrollLeftBtn || !scrollRightBtn) return;
    
            const scrollLeft = tabsContainer.scrollLeft;
            const maxScroll = tabsContainer.scrollWidth - tabsContainer.clientWidth;
    
            if (scrollLeft <= 0) {
                scrollLeftBtn.classList.remove('show');
            } else {
                scrollLeftBtn.classList.add('show');
            }
    
            if (scrollLeft >= maxScroll - 1) {
                scrollRightBtn.classList.remove('show');
            } else {
                scrollRightBtn.classList.add('show');
            }
        }
    
        // Scroll left
        if (scrollLeftBtn) {
            scrollLeftBtn.addEventListener('click', function() {
                tabsContainer.scrollBy({
                    left: -200,
                    behavior: 'smooth'
                });
            });
        }
    
        // Scroll right
        if (scrollRightBtn) {
            scrollRightBtn.addEventListener('click', function() {
                tabsContainer.scrollBy({
                    left: 200,
                    behavior: 'smooth'
                });
            });
        }
    
        // Listen to scroll events
        if (tabsContainer) {
            tabsContainer.addEventListener('scroll', updateScrollButtons);
        }
    
        // Check on load and resize
        checkScroll();
        window.addEventListener('resize', checkScroll);
    
        // Smooth scroll to active tab on page load
        const activeTab = document.querySelector('.nav-tabs .nav-link.active');
        if (activeTab && tabsContainer) {
            setTimeout(() => {
                activeTab.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                    inline: 'center'
                });
            }, 100);
        }
    });
    </script>
    