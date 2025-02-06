<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <x-layouts.head />
    </head>
    <body> 
        <section class='w-full lg:grid lg:grid-cols-5'>
            <div class="hidden bg-muted lg:block col-span-3">
                @php
                // Determine which image to show based on the route
                $imagePath = request()->routeIs('login') 
                    ? '/img/login.jpg' 
                    : (request()->routeIs('register') 
                        ? '/img/register.jpg' 
                        : '/img/login2.jpg'); // Optional fallback image
            @endphp

            <img src="{{ asset($imagePath) }}" 
                 alt="Page Image" 
                 class='h-screen w-full object-cover '/>
            </div>
              <div class='h-screen w-3/4 ml-[10%] flex items-center justify-center col-span-2 grow px-3 font-sans antialiased'>
                
                {{ $slot }}
              </div>
          </section>
        

    </body>
</html>
