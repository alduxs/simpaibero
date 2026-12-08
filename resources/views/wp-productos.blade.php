@include('layouts.wp-header-int')

<main>


    <!--Seccion 10-->
    <section class="section-productos">
        <div class="container">

            <div class="row">

                <div class="col-12 col-lg-10 offset-lg-1">
                    @if($find == 1 || $find == 0)
                        @if($flag == 0)
                            @if(count($productos) == 0)
                                <div class="row" data-aos="fade-right" data-aos-delay="50" data-aos-duration="1000">
                                    <div class="col-12">
                                        <h2>Resultados para la busqueda: {{ $searchTerm}}</h2>
                                    </div>

                                    <div class="col-12" style="min-height: 200px">
                                        <p>No se encontraron resultados para el término de búsqueda ingresado.</p>
                                    </div>
                                </div>
                            @else
                                <div class="row" data-aos="fade-right" data-aos-delay="50" data-aos-duration="1000">
                                    <div class="col-12">
                                        <h2>Resultados para la busqueda: {{ $searchTerm}}</h2>
                                    </div>
                                    @foreach( $productos as $producto )
                                    @php
                                    $categoryName = optional($producto->getCategoria)->categoryName;
                                    @endphp
                                    <div class="col-12 col-md-4">
                                        <div class="card  separacion-2-columnas" style="border-radius: 0;">
                                            <img src="{{ filled($categoryName) ? asset('assets/productos/big/' . optional($producto->portada)->imageName) : asset('assets/images/maquina-muestra1.png') }}" class="card-img-top"
                                                style="border-radius: 0;">
                                            <h3>{{ $producto->productName }}</h3>
                                            @if (filled($producto->productTag))
                                            <h4>{{ $producto->productTag }}</h4>
                                            @endif
                                            <div class="card-body">
                                                <p><a href="{{ url('/productos/' . Str::lower(Str::ascii($categoryName ?: 'sin-categoria')) . '/' . $producto->productHash) }}" class="link-buton-block">Ver más</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @endif

                        @else
                            <div class="row" data-aos="fade-right" data-aos-delay="50" data-aos-duration="1000" >
                                <div class="col-12">
                                    <h2>Resultados para la busqueda: {{ $searchTerm}}</h2>
                                </div>

                                <div class="col-12" style="min-height: 200px">
                                    <p>Es necesario ingresar un término de búsqueda.</p>
                                </div>

                            </div>
                        @endif
                    @else
                    @php
                    $categoria = 0;
                    @endphp
                    <!-- AMASADORAS -->
                    @foreach( $productos as $producto )
                    @php
                    $categoryName = optional($producto->getCategoria)->categoryName;
                    $categoryId = optional($producto->getCategoria)->categoryId;
                    @endphp
                    @if($categoria != $categoryId)


                    @if($categoria == 0)
                    <div class="row" data-aos="fade-right" data-aos-delay="50" data-aos-duration="1000"
                        id="{{ str_replace(' ', '-', Str::lower(Str::ascii($categoryName ?: 'sin-categoria'))) }}">

                        @if (filled($categoryName))
                        <div class="col-12">
                            <h2>{{ Str::upper($categoryName) }}</h2>
                        </div>
                        @endif
                        @php
                        $categoria = $categoryId;
                        @endphp
                        <div class="col-12 col-md-4">
                            <div class="card  separacion-2-columnas" style="border-radius: 0;">
                                <img src="{{ filled($categoryName) ? asset('assets/productos/big/' . optional($producto->portada)->imageName) : asset('assets/images/maquina-muestra1.png') }}" class="card-img-top"
                                    style="border-radius: 0;">
                                <h3>{{ $producto->productName }}</h3>
                                @if (filled($producto->productTag))
                                <h4>{{ $producto->productTag }}</h4>
                                @endif
                                <div class="card-body">
                                    <p><a href="{{ url('/productos/' . Str::lower(Str::ascii($categoryName ?: 'sin-categoria')) . '/' . $producto->productHash) }}" class="link-buton-block">Ver más</a></p>
                                </div>
                            </div>
                        </div>
                        @else
                    </div>
                    <div class="row" data-aos="fade-right" data-aos-delay="50" data-aos-duration="1000"
                        id="{{ str_replace(' ', '-', Str::lower(Str::ascii($categoryName ?: 'sin-categoria'))) }}">

                        @if (filled($categoryName))
                        <div class="col-12">
                            <h2>{{ Str::upper($categoryName) }}</h2>
                        </div>
                        @endif
                        @php
                        $categoria = $categoryId;
                        @endphp
                        <div class="col-12 col-md-4">
                            <div class="card  separacion-2-columnas" style="border-radius: 0;">
                                <img src="{{ filled($categoryName) ? asset('assets/productos/big/' . optional($producto->portada)->imageName) : asset('assets/images/maquina-muestra1.png') }}" class="card-img-top"
                                    style="border-radius: 0;">
                                <h3>{{ $producto->productName }}</h3>
                                @if (filled($producto->productTag))
                                <h4>{{ $producto->productTag }}</h4>
                                @endif
                                <div class="card-body">
                                    <p><a href="{{ url('/productos/' . Str::lower(Str::ascii($categoryName ?: 'sin-categoria')) . '/' . $producto->productHash) }}" class="link-buton-block">Ver más</a></p>
                                </div>
                            </div>
                        </div>
                        @endif
                        @else
                        <div class="col-12 col-md-4">
                            <div class="card  separacion-2-columnas" style="border-radius: 0;">
                                <img src="{{ filled($categoryName) ? asset('assets/productos/big/' . optional($producto->portada)->imageName) : asset('assets/images/maquina-muestra1.png') }}" class="card-img-top"
                                    style="border-radius: 0;">
                                <h3>{{ $producto->productName }}</h3>
                                @if (filled($producto->productTag))
                                <h4>{{ $producto->productTag }}</h4>
                                @endif
                                <div class="card-body">
                                    <p><a href="{{ url('/productos/' . Str::lower(Str::ascii($categoryName ?: 'sin-categoria')) . '/' . $producto->productHash) }}" class="link-buton-block">Ver más</a></p>
                                </div>
                            </div>
                        </div>

                        @endif



                        @endforeach

                    </div>
                    @endif
                </div>




            </div>
    </section>
    <!-- Fin Seccion 10-->


</main>

@include('layouts.wp-footer')
