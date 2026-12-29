@extends('layout.app')
@section('content')
    @include('component.MenuBar')
    @include('component.HeroSlider')
    @include('component.TopCategories')
    @include('component.ExclusiveProducts')
    @include('component.TopBrands')
    @include('component.Footer')
    <script>
        (async () => {
            await Promise.all([
                Category(),
                Hero(),
                TopCategory()
            ]);
            $(".preloader").delay(90).fadeOut(100).addClass('loaded');
            await Promise.all([
                Popular(),
                New(),
                Top(),
                Special(),
                Trending()
            ]);
        })()
    </script>
@endsection

