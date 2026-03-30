{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        <style>
            /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}:host,html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}dialog{padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]{display:none}*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: }.absolute{position:absolute}.relative{position:relative}.-left-20{left:-5rem}.top-0{top:0px}.-bottom-16{bottom:-4rem}.-left-16{left:-4rem}.-mx-3{margin-left:-0.75rem;margin-right:-0.75rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.flex{display:flex}.grid{display:grid}.hidden{display:none}.aspect-video{aspect-ratio:16 / 9}.size-12{width:3rem;height:3rem}.size-5{width:1.25rem;height:1.25rem}.size-6{width:1.5rem;height:1.5rem}.h-12{height:3rem}.h-40{height:10rem}.h-full{height:100%}.min-h-screen{min-height:100vh}.w-full{width:100%}.w-\[calc\(100\%\+8rem\)\]{width:calc(100% + 8rem)}.w-auto{width:auto}.max-w-\[877px\]{max-width:877px}.max-w-2xl{max-width:42rem}.flex-1{flex:1 1 0%}.shrink-0{flex-shrink:0}.grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.flex-col{flex-direction:column}.items-start{align-items:flex-start}.items-center{align-items:center}.items-stretch{align-items:stretch}.justify-end{justify-content:flex-end}.justify-center{justify-content:center}.gap-2{gap:0.5rem}.gap-4{gap:1rem}.gap-6{gap:1.5rem}.self-center{align-self:center}.overflow-hidden{overflow:hidden}.rounded-\[10px\]{border-radius:10px}.rounded-full{border-radius:9999px}.rounded-lg{border-radius:0.5rem}.rounded-md{border-radius:0.375rem}.rounded-sm{border-radius:0.125rem}.bg-\[\#FF2D20\]\/10{background-color:rgb(255 45 32 / 0.1)}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.from-transparent{--tw-gradient-from:transparent var(--tw-gradient-from-position);--tw-gradient-to:rgb(0 0 0 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-white{--tw-gradient-to:rgb(255 255 255 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #fff var(--tw-gradient-via-position), var(--tw-gradient-to)}.to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}.stroke-\[\#FF2D20\]{stroke:#FF2D20}.object-cover{object-fit:cover}.object-top{object-position:top}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.py-10{padding-top:2.5rem;padding-bottom:2.5rem}.px-3{padding-left:0.75rem;padding-right:0.75rem}.py-16{padding-top:4rem;padding-bottom:4rem}.py-2{padding-top:0.5rem;padding-bottom:0.5rem}.pt-3{padding-top:0.75rem}.text-center{text-align:center}.font-sans{font-family:Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji}.text-sm{font-size:0.875rem;line-height:1.25rem}.text-sm\/relaxed{font-size:0.875rem;line-height:1.625}.text-xl{font-size:1.25rem;line-height:1.75rem}.font-semibold{font-weight:600}.text-black{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-\[0px_14px_34px_0px_rgba\(0\2c 0\2c 0\2c 0\.08\)\]{--tw-shadow:0px 14px 34px 0px rgba(0,0,0,0.08);--tw-shadow-colored:0px 14px 34px 0px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.ring-transparent{--tw-ring-color:transparent}.ring-white\/\[0\.05\]{--tw-ring-color:rgb(255 255 255 / 0.05)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.06\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.06));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.25\)\]{--tw-drop-shadow:drop-shadow(0px 4px 34px rgba(0,0,0,0.25));filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.duration-300{transition-duration:300ms}.selection\:bg-\[\#FF2D20\] *::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-\[\#FF2D20\]::selection{--tw-bg-opacity:1;background-color:rgb(255 45 32 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-black:hover{--tw-text-opacity:1;color:rgb(0 0 0 / var(--tw-text-opacity))}.hover\:text-black\/70:hover{color:rgb(0 0 0 / 0.7)}.hover\:ring-black\/20:hover{--tw-ring-color:rgb(0 0 0 / 0.2)}.focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.focus-visible\:ring-1:focus-visible{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}@media (min-width: 640px){.sm\:size-16{width:4rem;height:4rem}.sm\:size-6{width:1.5rem;height:1.5rem}.sm\:pt-5{padding-top:1.25rem}}@media (min-width: 768px){.md\:row-span-3{grid-row:span 3 / span 3}}@media (min-width: 1024px){.lg\:col-start-2{grid-column-start:2}.lg\:h-16{height:4rem}.lg\:max-w-7xl{max-width:80rem}.lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.lg\:flex-col{flex-direction:column}.lg\:items-end{align-items:flex-end}.lg\:justify-center{justify-content:center}.lg\:gap-8{gap:2rem}.lg\:p-10{padding:2.5rem}.lg\:pb-10{padding-bottom:2.5rem}.lg\:pt-0{padding-top:0px}.lg\:text-\[\#FF2D20\]{--tw-text-opacity:1;color:rgb(255 45 32 / var(--tw-text-opacity))}}@media (prefers-color-scheme: dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:bg-black{--tw-bg-opacity:1;background-color:rgb(0 0 0 / var(--tw-bg-opacity))}.dark\:bg-zinc-900{--tw-bg-opacity:1;background-color:rgb(24 24 27 / var(--tw-bg-opacity))}.dark\:via-zinc-900{--tw-gradient-to:rgb(24 24 27 / 0)  var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), #18181b var(--tw-gradient-via-position), var(--tw-gradient-to)}.dark\:to-zinc-900{--tw-gradient-to:#18181b var(--tw-gradient-to-position)}.dark\:text-white\/50{color:rgb(255 255 255 / 0.5)}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:text-white\/70{color:rgb(255 255 255 / 0.7)}.dark\:ring-zinc-800{--tw-ring-opacity:1;--tw-ring-color:rgb(39 39 42 / var(--tw-ring-opacity))}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:hover\:text-white\/70:hover{color:rgb(255 255 255 / 0.7)}.dark\:hover\:text-white\/80:hover{color:rgb(255 255 255 / 0.8)}.dark\:hover\:ring-zinc-700:hover{--tw-ring-opacity:1;--tw-ring-color:rgb(63 63 70 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-\[\#FF2D20\]:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 45 32 / var(--tw-ring-opacity))}.dark\:focus-visible\:ring-white:focus-visible{--tw-ring-opacity:1;--tw-ring-color:rgb(255 255 255 / var(--tw-ring-opacity))}}
        </style>
    </head>
    <body class="font-sans antialiased dark:bg-black dark:text-white/50">
        <div className="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
            <img id="background" class="absolute -left-20 top-0 max-w-[877px]" src="https://laravel.com/assets/img/welcome/background.svg" />
            <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white">
                <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                    <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                        <div class="flex lg:justify-center lg:col-start-2">
                            <svg class="h-12 w-auto text-white lg:h-16 lg:text-[#FF2D20]" viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M61.8548 14.6253C61.8778 14.7102 61.8895 14.7978 61.8897 14.8858V28.5615C61.8898 28.737 61.8434 28.9095 61.7554 29.0614C61.6675 29.2132 61.5409 29.3392 61.3887 29.4265L49.9104 36.0351V49.1337C49.9104 49.4902 49.7209 49.8192 49.4118 49.9987L25.4519 63.7916C25.3971 63.8227 25.3372 63.8427 25.2774 63.8639C25.255 63.8714 25.2338 63.8851 25.2101 63.8913C25.0426 63.9354 24.8666 63.9354 24.6991 63.8913C24.6716 63.8838 24.6467 63.8689 24.6205 63.8589C24.5657 63.8389 24.5084 63.8215 24.456 63.7916L0.501061 49.9987C0.348882 49.9113 0.222437 49.7853 0.134469 49.6334C0.0465019 49.4816 0.000120578 49.3092 0 49.1337L0 8.10652C0 8.01678 0.0124642 7.92953 0.0348998 7.84477C0.0423783 7.8161 0.0598282 7.78993 0.0697995 7.76126C0.0884958 7.70891 0.105946 7.65531 0.133367 7.6067C0.152063 7.5743 0.179485 7.54812 0.20192 7.51821C0.230588 7.47832 0.256763 7.43719 0.290416 7.40229C0.319084 7.37362 0.356476 7.35243 0.388883 7.32751C0.425029 7.29759 0.457436 7.26518 0.498568 7.2415L12.4779 0.345059C12.6296 0.257786 12.8015 0.211853 12.9765 0.211853C13.1515 0.211853 13.3234 0.257786 13.475 0.345059L25.4531 7.2415H25.4556C25.4955 7.26643 25.5292 7.29759 25.5653 7.32626C25.5977 7.35119 25.6339 7.37362 25.6625 7.40104C25.6974 7.43719 25.7224 7.47832 25.7523 7.51821C25.7735 7.54812 25.8021 7.5743 25.8196 7.6067C25.8483 7.65656 25.8645 7.70891 25.8844 7.76126C25.8944 7.78993 25.9118 7.8161 25.9193 7.84602C25.9423 7.93096 25.954 8.01853 25.9542 8.10652V33.7317L35.9355 27.9844V14.8846C35.9355 14.7973 35.948 14.7088 35.9704 14.6253C35.9792 14.5954 35.9954 14.5692 36.0053 14.5405C36.0253 14.4882 36.0427 14.4346 36.0702 14.386C36.0888 14.3536 36.1163 14.3274 36.1375 14.2975C36.1674 14.2576 36.1923 14.2165 36.2272 14.1816C36.2559 14.1529 36.292 14.1317 36.3244 14.1068C36.3618 14.0769 36.3942 14.0445 36.4341 14.0208L48.4147 7.12434C48.5663 7.03694 48.7383 6.99094 48.9133 6.99094C49.0883 6.99094 49.2602 7.03694 49.4118 7.12434L61.3899 14.0208C61.4323 14.0457 61.4647 14.0769 61.5021 14.1055C61.5333 14.1305 61.5694 14.1529 61.5981 14.1803C61.633 14.2165 61.6579 14.2576 61.6878 14.2975C61.7103 14.3274 61.7377 14.3536 61.7551 14.386C61.7838 14.4346 61.8 14.4882 61.8199 14.5405C61.8312 14.5692 61.8474 14.5954 61.8548 14.6253ZM59.893 27.9844V16.6121L55.7013 19.0252L49.9104 22.3593V33.7317L59.8942 27.9844H59.893ZM47.9149 48.5566V37.1768L42.2187 40.4299L25.953 49.7133V61.2003L47.9149 48.5566ZM1.99677 9.83281V48.5566L23.9562 61.199V49.7145L12.4841 43.2219L12.4804 43.2194L12.4754 43.2169C12.4368 43.1945 12.4044 43.1621 12.3682 43.1347C12.3371 43.1097 12.3009 43.0898 12.2735 43.0624L12.271 43.0586C12.2386 43.0275 12.2162 42.9888 12.1887 42.9539C12.1638 42.9203 12.1339 42.8916 12.114 42.8567L12.1127 42.853C12.0903 42.8156 12.0766 42.7707 12.0604 42.7283C12.0442 42.6909 12.023 42.656 12.013 42.6161C12.0005 42.5688 11.998 42.5177 11.9931 42.4691C11.9881 42.4317 11.9781 42.3943 11.9781 42.3569V15.5801L6.18848 12.2446L1.99677 9.83281ZM12.9777 2.36177L2.99764 8.10652L12.9752 13.8513L22.9541 8.10527L12.9752 2.36177H12.9777ZM18.1678 38.2138L23.9574 34.8809V9.83281L19.7657 12.2459L13.9749 15.5801V40.6281L18.1678 38.2138ZM48.9133 9.14105L38.9344 14.8858L48.9133 20.6305L58.8909 14.8846L48.9133 9.14105ZM47.9149 22.3593L42.124 19.0252L37.9323 16.6121V27.9844L43.7219 31.3174L47.9149 33.7317V22.3593ZM24.9533 47.987L39.59 39.631L46.9065 35.4555L36.9352 29.7145L25.4544 36.3242L14.9907 42.3482L24.9533 47.987Z" fill="currentColor"/></svg>
                        </div>
                        @if (Route::has('login'))
                            <nav class="-mx-3 flex flex-1 justify-end">
                                @auth
                                    <a
                                        href="{{ url('/dashboard') }}"
                                        class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                                    >
                                        Dashboard
                                    </a>
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                                    >
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a
                                            href="{{ route('register') }}"
                                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                                        >
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </nav>
                        @endif
                    </header>

                    <main class="mt-6">
                        <div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                            <a
                                href="https://laravel.com/docs"
                                id="docs-card"
                                class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] md:row-span-3 lg:p-10 lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                            >
                                <div id="screenshot-container" class="relative flex w-full flex-1 items-stretch">
                                    <img
                                        src="https://laravel.com/assets/img/welcome/docs-light.svg"
                                        alt="Laravel documentation screenshot"
                                        class="aspect-video h-full w-full flex-1 rounded-[10px] object-top object-cover drop-shadow-[0px_4px_34px_rgba(0,0,0,0.06)] dark:hidden"
                                        onerror="
                                            document.getElementById('screenshot-container').classList.add('!hidden');
                                            document.getElementById('docs-card').classList.add('!row-span-1');
                                            document.getElementById('docs-card-content').classList.add('!flex-row');
                                            document.getElementById('background').classList.add('!hidden');
                                        "
                                    />
                                    <img
                                        src="https://laravel.com/assets/img/welcome/docs-dark.svg"
                                        alt="Laravel documentation screenshot"
                                        class="hidden aspect-video h-full w-full flex-1 rounded-[10px] object-top object-cover drop-shadow-[0px_4px_34px_rgba(0,0,0,0.25)] dark:block"
                                    />
                                    <div
                                        class="absolute -bottom-16 -left-16 h-40 w-[calc(100%+8rem)] bg-gradient-to-b from-transparent via-white to-white dark:via-zinc-900 dark:to-zinc-900"
                                    ></div>
                                </div>

                                <div class="relative flex items-center gap-6 lg:items-end">
                                    <div id="docs-card-content" class="flex items-start gap-6 lg:flex-col">
                                        <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                            <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path fill="#FF2D20" d="M23 4a1 1 0 0 0-1.447-.894L12.224 7.77a.5.5 0 0 1-.448 0L2.447 3.106A1 1 0 0 0 1 4v13.382a1.99 1.99 0 0 0 1.105 1.79l9.448 4.728c.14.065.293.1.447.1.154-.005.306-.04.447-.105l9.453-4.724a1.99 1.99 0 0 0 1.1-1.789V4ZM3 6.023a.25.25 0 0 1 .362-.223l7.5 3.75a.251.251 0 0 1 .138.223v11.2a.25.25 0 0 1-.362.224l-7.5-3.75a.25.25 0 0 1-.138-.22V6.023Zm18 11.2a.25.25 0 0 1-.138.224l-7.5 3.75a.249.249 0 0 1-.329-.099.249.249 0 0 1-.033-.12V9.772a.251.251 0 0 1 .138-.224l7.5-3.75a.25.25 0 0 1 .362.224v11.2Z"/><path fill="#FF2D20" d="m3.55 1.893 8 4.048a1.008 1.008 0 0 0 .9 0l8-4.048a1 1 0 0 0-.9-1.785l-7.322 3.706a.506.506 0 0 1-.452 0L4.454.108a1 1 0 0 0-.9 1.785H3.55Z"/></svg>
                                        </div>

                                        <div class="pt-3 sm:pt-5 lg:pt-0">
                                            <h2 class="text-xl font-semibold text-black dark:text-white">Documentation</h2>

                                            <p class="mt-4 text-sm/relaxed">
                                                Laravel has wonderful documentation covering every aspect of the framework. Whether you are a newcomer or have prior experience with Laravel, we recommend reading our documentation from beginning to end.
                                            </p>
                                        </div>
                                    </div>

                                    <svg class="size-6 shrink-0 stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                                </div>
                            </a>

                            <a
                                href="https://laracasts.com"
                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                            >
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><g fill="#FF2D20"><path d="M24 8.25a.5.5 0 0 0-.5-.5H.5a.5.5 0 0 0-.5.5v12a2.5 2.5 0 0 0 2.5 2.5h19a2.5 2.5 0 0 0 2.5-2.5v-12Zm-7.765 5.868a1.221 1.221 0 0 1 0 2.264l-6.626 2.776A1.153 1.153 0 0 1 8 18.123v-5.746a1.151 1.151 0 0 1 1.609-1.035l6.626 2.776ZM19.564 1.677a.25.25 0 0 0-.177-.427H15.6a.106.106 0 0 0-.072.03l-4.54 4.543a.25.25 0 0 0 .177.427h3.783c.027 0 .054-.01.073-.03l4.543-4.543ZM22.071 1.318a.047.047 0 0 0-.045.013l-4.492 4.492a.249.249 0 0 0 .038.385.25.25 0 0 0 .14.042h5.784a.5.5 0 0 0 .5-.5v-2a2.5 2.5 0 0 0-1.925-2.432ZM13.014 1.677a.25.25 0 0 0-.178-.427H9.101a.106.106 0 0 0-.073.03l-4.54 4.543a.25.25 0 0 0 .177.427H8.4a.106.106 0 0 0 .073-.03l4.54-4.543ZM6.513 1.677a.25.25 0 0 0-.177-.427H2.5A2.5 2.5 0 0 0 0 3.75v2a.5.5 0 0 0 .5.5h1.4a.106.106 0 0 0 .073-.03l4.54-4.543Z"/></g></svg>
                                </div>

                                <div class="pt-3 sm:pt-5">
                                    <h2 class="text-xl font-semibold text-black dark:text-white">Laracasts</h2>

                                    <p class="mt-4 text-sm/relaxed">
                                        Laracasts offers thousands of video tutorials on Laravel, PHP, and JavaScript development. Check them out, see for yourself, and massively level up your development skills in the process.
                                    </p>
                                </div>

                                <svg class="size-6 shrink-0 self-center stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                            </a>

                            <a
                                href="https://laravel-news.com"
                                class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                            >
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><g fill="#FF2D20"><path d="M8.75 4.5H5.5c-.69 0-1.25.56-1.25 1.25v4.75c0 .69.56 1.25 1.25 1.25h3.25c.69 0 1.25-.56 1.25-1.25V5.75c0-.69-.56-1.25-1.25-1.25Z"/><path d="M24 10a3 3 0 0 0-3-3h-2V2.5a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2V20a3.5 3.5 0 0 0 3.5 3.5h17A3.5 3.5 0 0 0 24 20V10ZM3.5 21.5A1.5 1.5 0 0 1 2 20V3a.5.5 0 0 1 .5-.5h14a.5.5 0 0 1 .5.5v17c0 .295.037.588.11.874a.5.5 0 0 1-.484.625L3.5 21.5ZM22 20a1.5 1.5 0 1 1-3 0V9.5a.5.5 0 0 1 .5-.5H21a1 1 0 0 1 1 1v10Z"/><path d="M12.751 6.047h2a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-2A.75.75 0 0 1 12 7.3v-.5a.75.75 0 0 1 .751-.753ZM12.751 10.047h2a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-2A.75.75 0 0 1 12 11.3v-.5a.75.75 0 0 1 .751-.753ZM4.751 14.047h10a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-10A.75.75 0 0 1 4 15.3v-.5a.75.75 0 0 1 .751-.753ZM4.75 18.047h7.5a.75.75 0 0 1 .75.75v.5a.75.75 0 0 1-.75.75h-7.5A.75.75 0 0 1 4 19.3v-.5a.75.75 0 0 1 .75-.753Z"/></g></svg>
                                </div>

                                <div class="pt-3 sm:pt-5">
                                    <h2 class="text-xl font-semibold text-black dark:text-white">Laravel News</h2>

                                    <p class="mt-4 text-sm/relaxed">
                                        Laravel News is a community driven portal and newsletter aggregating all of the latest and most important news in the Laravel ecosystem, including new package releases and tutorials.
                                    </p>
                                </div>

                                <svg class="size-6 shrink-0 self-center stroke-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                            </a>

                            <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800">
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16">
                                    <svg class="size-5 sm:size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <g fill="#FF2D20">
                                            <path
                                                d="M16.597 12.635a.247.247 0 0 0-.08-.237 2.234 2.234 0 0 1-.769-1.68c.001-.195.03-.39.084-.578a.25.25 0 0 0-.09-.267 8.8 8.8 0 0 0-4.826-1.66.25.25 0 0 0-.268.181 2.5 2.5 0 0 1-2.4 1.824.045.045 0 0 0-.045.037 12.255 12.255 0 0 0-.093 3.86.251.251 0 0 0 .208.214c2.22.366 4.367 1.08 6.362 2.118a.252.252 0 0 0 .32-.079 10.09 10.09 0 0 0 1.597-3.733ZM13.616 17.968a.25.25 0 0 0-.063-.407A19.697 19.697 0 0 0 8.91 15.98a.25.25 0 0 0-.287.325c.151.455.334.898.548 1.328.437.827.981 1.594 1.619 2.28a.249.249 0 0 0 .32.044 29.13 29.13 0 0 0 2.506-1.99ZM6.303 14.105a.25.25 0 0 0 .265-.274 13.048 13.048 0 0 1 .205-4.045.062.062 0 0 0-.022-.07 2.5 2.5 0 0 1-.777-.982.25.25 0 0 0-.271-.149 11 11 0 0 0-5.6 2.815.255.255 0 0 0-.075.163c-.008.135-.02.27-.02.406.002.8.084 1.598.246 2.381a.25.25 0 0 0 .303.193 19.924 19.924 0 0 1 5.746-.438ZM9.228 20.914a.25.25 0 0 0 .1-.393 11.53 11.53 0 0 1-1.5-2.22 12.238 12.238 0 0 1-.91-2.465.248.248 0 0 0-.22-.187 18.876 18.876 0 0 0-5.69.33.249.249 0 0 0-.179.336c.838 2.142 2.272 4 4.132 5.353a.254.254 0 0 0 .15.048c1.41-.01 2.807-.282 4.117-.802ZM18.93 12.957l-.005-.008a.25.25 0 0 0-.268-.082 2.21 2.21 0 0 1-.41.081.25.25 0 0 0-.217.2c-.582 2.66-2.127 5.35-5.75 7.843a.248.248 0 0 0-.09.299.25.25 0 0 0 .065.091 28.703 28.703 0 0 0 2.662 2.12.246.246 0 0 0 .209.037c2.579-.701 4.85-2.242 6.456-4.378a.25.25 0 0 0 .048-.189 13.51 13.51 0 0 0-2.7-6.014ZM5.702 7.058a.254.254 0 0 0 .2-.165A2.488 2.488 0 0 1 7.98 5.245a.093.093 0 0 0 .078-.062 19.734 19.734 0 0 1 3.055-4.74.25.25 0 0 0-.21-.41 12.009 12.009 0 0 0-10.4 8.558.25.25 0 0 0 .373.281 12.912 12.912 0 0 1 4.826-1.814ZM10.773 22.052a.25.25 0 0 0-.28-.046c-.758.356-1.55.635-2.365.833a.25.25 0 0 0-.022.48c1.252.43 2.568.65 3.893.65.1 0 .2 0 .3-.008a.25.25 0 0 0 .147-.444c-.526-.424-1.1-.917-1.673-1.465ZM18.744 8.436a.249.249 0 0 0 .15.228 2.246 2.246 0 0 1 1.352 2.054c0 .337-.08.67-.23.972a.25.25 0 0 0 .042.28l.007.009a15.016 15.016 0 0 1 2.52 4.6.25.25 0 0 0 .37.132.25.25 0 0 0 .096-.114c.623-1.464.944-3.039.945-4.63a12.005 12.005 0 0 0-5.78-10.258.25.25 0 0 0-.373.274c.547 2.109.85 4.274.901 6.453ZM9.61 5.38a.25.25 0 0 0 .08.31c.34.24.616.561.8.935a.25.25 0 0 0 .3.127.631.631 0 0 1 .206-.034c2.054.078 4.036.772 5.69 1.991a.251.251 0 0 0 .267.024c.046-.024.093-.047.141-.067a.25.25 0 0 0 .151-.23A29.98 29.98 0 0 0 15.957.764a.25.25 0 0 0-.16-.164 11.924 11.924 0 0 0-2.21-.518.252.252 0 0 0-.215.076A22.456 22.456 0 0 0 9.61 5.38Z"
                                            />
                                        </g>
                                    </svg>
                                </div>

                                <div class="pt-3 sm:pt-5">
                                    <h2 class="text-xl font-semibold text-black dark:text-white">Vibrant Ecosystem</h2>

                                    <p class="mt-4 text-sm/relaxed">
                                        Laravel's robust library of first-party tools and libraries, such as <a href="https://forge.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white dark:focus-visible:ring-[#FF2D20]">Forge</a>, <a href="https://vapor.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Vapor</a>, <a href="https://nova.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Nova</a>, <a href="https://envoyer.io" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Envoyer</a>, and <a href="https://herd.laravel.com" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Herd</a> help you take your projects to the next level. Pair them with powerful open source libraries like <a href="https://laravel.com/docs/billing" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Cashier</a>, <a href="https://laravel.com/docs/dusk" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Dusk</a>, <a href="https://laravel.com/docs/broadcasting" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Echo</a>, <a href="https://laravel.com/docs/horizon" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Horizon</a>, <a href="https://laravel.com/docs/sanctum" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Sanctum</a>, <a href="https://laravel.com/docs/telescope" class="rounded-sm underline hover:text-black focus:outline-none focus-visible:ring-1 focus-visible:ring-[#FF2D20] dark:hover:text-white">Telescope</a>, and more.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </main>

                    <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html> --}}


<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pro Odonto</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/assets/css/site.css">
    <link rel="icon" href="/assets/img/icons/icon.png" type="image/x-icon">

</head>

<body>
    <header class="site">
        <div class="container nav">
            <a href="{{ url('/') }}" class="logo" aria-label="Pro-Odonto - Início">
                <img src="/assets/img/logoOdonto.png" alt="Pro-Odonto" width="40" height="40" decoding="async"
                    fetchpriority="high">
                {{-- <span>Pro Odonto</span> --}}
            </a>
            <nav class="nav-actions">
                <a href="#tratamentos" class="btn btn--ghost">Tratamentos</a>
                <a href="#sobre" class="btn btn--ghost">Sobre</a>
                <a href="#equipe" class="btn btn--ghost">Equipe</a>
                <a href="#convenios" class="btn btn--ghost">Convênios</a>
                <a href="#contato" class="btn btn--ghost">Contato</a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn--primary">Ir para o Painel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn--primary"
                            aria-label="Área do Dentista (login por CPF)">
                            Área do Dentista
                        </a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>
    <section class="hero">
        <div class="container hero-card">
            <div class="hero-wrap">
                <div class="hero-copy">
                    <span class="badge">Clínica Odontológica</span>
                    <h1>Sorrisos saudáveis, atendimento humano.</h1>
                    <p>
                        Na <strong>Pro Odonto</strong> você encontra prevenção, estética e reabilitação com
                        tecnologia e uma equipe atenciosa. Pacientes têm informações claras; dentistas contam com
                        um sistema interno seguro para gestão de atendimentos.
                    </p>
                    <div class="hero-cta">
                        <a href="#contato" class="btn btn--primary">Agendar atendimento</a>
                        <a href="#sobre" class="btn btn--ghost">Conheça a clínica</a>
                    </div>
                </div>

                <div class="hero-media">
                    <div class="mock">
                        <!-- imagem ilustrativa; substitua por uma foto da clínica -->
                        <img src="/assets/img/consultorio.jpg" alt="Ambiente da clínica odontológica" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DIFERENCIAIS -->
    <section class="section">
        <div class="container">
            <h2>Nossos diferenciais</h2>
            <p class="lead">Eficiência clínica para pacientes, organização e produtividade para dentistas.</p>

            <div class="grid grid--3">
                <article class="card card--feature">
                    <div class="card-media">
                        <img src="/assets/img/diferencial/atendimentoCompleto.jpg"
                            alt="Atendimento odontológico completo" loading="lazy" decoding="async"
                            sizes="(min-width: 768px) 33vw, 100vw" width="960" height="640">
                    </div>
                    <div class="card-body">
                        <h3>Atendimento completo</h3>
                        <p>Do check-up ao tratamento, em um único lugar, com protocolos modernos e materiais de alto
                            padrão.</p>
                    </div>
                </article>

                <article class="card card--feature">
                    <div class="card-media">
                        <img src="/assets/img/diferencial/prontuario.jpg" alt="Prontuário claro e organizado"
                            loading="lazy" decoding="async" sizes="(min-width: 768px) 33vw, 100vw" width="960"
                            height="640">
                    </div>
                    <div class="card-body">
                        <h3>Prontuário claro</h3>
                        <p>Explicamos cada etapa do seu cuidado. Transparência em planos, particular e autorizações.</p>
                    </div>
                </article>

                <article class="card card--feature">
                    <div class="card-media">
                        <img src="/assets/img/diferencial/sistemaSeg.jpg" alt="Sistema seguro com acesso por CPF"
                            loading="lazy" decoding="async" sizes="(min-width: 768px) 33vw, 100vw" width="960"
                            height="640">
                    </div>
                    <div class="card-body">
                        <h3>Sistema seguro</h3>
                        <p>Profissionais acessam a <em>Área do Dentista</em> com CPF para gerenciar pacientes e agenda
                            com segurança.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- SOBRE -->
    <section id="sobre" class="section alt">
        <div class="container grid grid--2">
            <div>
                <h2>Sobre a Pro Odonto</h2>
                <p class="lead">
                    Unimos acolhimento e tecnologia para oferecer uma experiência tranquila e resolutiva. Nossa equipe
                    é formada por profissionais atualizados em diversas especialidades.
                </p>

                <ul class="list" role="list">
                    <li><span>✅</span> Clínico geral</li>
                    <li><span>✅</span> Radiografia e documentação digital</li>
                    <li><span>✅</span> Implantodonia (Implantes)</li>
                    <li><span>✅</span> Prótese dentaria</li>
                    <li><span>✅</span> Odontopediatria</li>
                    <li><span>✅</span> Periodontia</li>
                    <li><span>✅</span> Ortodontia</li>
                </ul>
            </div>
            <div class="card">
                <div class="pill" aria-hidden="true">📅 Segunda a Sexta</div>
                <div style="height:10px"></div>
                <div class="contact">
                    <div><strong>Endereço</strong><br /> Rua da Independência, 25 – Nazaré, Salvador-BA</div>
                    <div><strong>Telefone</strong><br /> <a href="tel:+5571999999999">(71) 3033-3200</a></div>
                    <div><strong>WhatsApp</strong><br /> <a href="https://wa.me/557199713200" target="_blank" rel="noopener noreferrer">Conversar agora</a></div>
                    <div><strong>E-mail</strong><br /> <a
                            href="mailto:contato@pro-odonto.com.br">contato@pro-odonto.com.br</a></div>
                </div>
            </div>
        </div>
    </section>

    <!-- TRATAMENTOS -->
    <section id="tratamentos" class="section">
        <div class="container">
            <h2>Tratamentos</h2>
            <p class="lead">Cuidamos de todas as fases do seu sorriso.</p>

            <div class="grid grid--3">
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/clinico.jpg" alt="Clínico e prevenção odontológica"
                            loading="lazy" decoding="async" width="1000" height="667"
                            sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Clínico & Prevenção</h3>
                        <p>Limpeza, profilaxia, restaurações estéticas e orientação diária de cuidados.</p>
                    </div>
                </article>
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/radiografia.jpg" alt="Radiografia e documentação digital"
                            loading="lazy" decoding="async" width="1000" height="667"
                            sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Radiografia & Documentação</h3>
                        <p>Imagens digitais para diagnóstico preciso e planejamento seguro do seu tratamento.</p>
                    </div>
                </article>
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/implante.jpg" alt="Implantodontia" loading="lazy"
                            decoding="async" width="1000" height="667" sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Implantodontia (Implantes)</h3>
                        <p class="truncate">Implantes devolvem estética, segurança e mastigação com técnicas atuais e
                            estrutura equipada.</p>
                        <details class="more">
                            <summary>Saiba mais</summary>
                            <p>Os implantes substituem os dentes perdidos e podem melhorar autoestima, dicção e
                                mastigação. Utilizamos protocolos modernos e materiais de alto padrão, com equipe
                                especializada.</p>
                        </details>
                    </div>
                </article>
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/orto.jpg" alt="Ortodontia" loading="lazy" decoding="async"
                            width="1000" height="667" sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Ortodontia</h3>
                        <p class="truncate">Correção de mordida e alinhamento dental para função e estética, em
                            qualquer idade.</p>
                        <details class="more">
                            <summary>Saiba mais</summary>
                            <p>Tratamentos voltados a prevenir, interceptar e corrigir más oclusões. Equipe experiente,
                                técnicas atualizadas e acompanhamento digital do progresso.</p>
                        </details>
                    </div>
                </article>
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/periodontia.jpg" alt="Periodontia" loading="lazy"
                            decoding="async" width="1000" height="667" sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Periodontia</h3>
                        <p>Prevenção e tratamento de gengiva e osso de suporte, mantendo dentes e sorrisos saudáveis.
                        </p>
                    </div>
                </article>
                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/protese.jpg" alt="Prótese dentária" loading="lazy"
                            decoding="async" width="1000" height="667" sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Prótese</h3>
                        <p class="truncate">Reabilitação estética e funcional com coroas, pontes e próteses
                            personalizadas.</p>
                        <details class="more">
                            <summary>Saiba mais</summary>
                            <p>Devolve estética, mastigação e fonética. Trabalhamos com materiais de alta performance e
                                planejamento integrado.</p>
                        </details>
                    </div>
                </article>

                <article class="card card--treatment">
                    <div class="card-media">
                        <img src="/assets/img/tratamentos/odontopediatria.jpg" alt="Odontopediatria" loading="lazy"
                            decoding="async" width="1000" height="667" sizes="(min-width:768px) 33vw, 100vw">
                    </div>
                    <div class="card-body">
                        <h3>Odontopediatria</h3>
                        <p class="truncate">Cuidado especializado para crianças, bebês e gestantes, com foco em
                            prevenção e acolhimento.</p>
                        <details class="more">
                            <summary>Saiba mais</summary>
                            <p>Ambiente adaptado, linguagem lúdica e protocolos que reduzem ansiedade e constroem bons
                                hábitos de higiene bucal.</p>
                        </details>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- EQUIPE -->
    <section id="equipe" class="section alt">
        <div class="container">
            <h2>Nossa equipe</h2>
            <p class="lead">Profissionais dedicados e em constante atualização.</p>

            <ul class="grid doctor-grid" aria-label="Equipe clínica">
                <!-- Dra. Ana -->
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/ana-carolina.jpg" alt="Dra. Ana Carolina Souza Santana"
                            loading="lazy" decoding="async" width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dra. Ana Carolina Souza Santana</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Ortodontia</li>
                            <li>Clínico Geral</li>
                            <li>Periodontia</li>
                            <li>Prótese</li>
                        </ul>
                    </div>
                </li>

                <!-- Dr. Raul -->
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/raul-peleteiro.png" alt="Dr. Raul Peleteiro Del Rio"
                            loading="lazy" decoding="async" width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dr. Raul Peleteiro Del Rio</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Implantodontia</li>
                            <li>Prótese</li>
                            <li>Periodontia</li>
                        </ul>
                    </div>
                </li>

                <!-- Dra. Fabielle -->
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/fabielle.png" alt="Dra. Fabielle Cunha de Oliveira"
                            loading="lazy" decoding="async" width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dra. Fabielle Cunha de Oliveira</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Implantodontia</li>
                            <li>Clínico Geral</li>
                            <li>Periodontia</li>
                        </ul>
                    </div>
                </li>

                <!-- Dra. Lilian -->
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/lilian.png" alt="Dra. Lilian Alvarenga" loading="lazy"
                            decoding="async" width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dra. Lilian Alvarenga</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Clínico Geral</li>
                            <li>Estética</li>
                            <li>Periodontia</li>
                        </ul>
                    </div>
                </li>
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/ana.png" alt="Dra. Ana Carolina Matos" loading="lazy"
                            decoding="async" width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dra. Ana Carolina Matos</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Clínico Geral</li>
                            <li>Estética</li>
                            <li>Periodontia</li>
                            <li>Odontopediatria</li>
                        </ul>
                    </div>
                </li>
                <li class="card card--doctor">
                    <figure class="doctor-media">
                        <img src="/assets/img/dentistas/milena.png" alt="Dra. Milena" loading="lazy" decoding="async"
                            width="800" height="800">
                    </figure>
                    <div class="doctor-body">
                        <h3 class="doctor-name">Dra. Milena</h3>
                        <p class="doctor-cro">CRO-BA 00000</p>
                        <ul class="tags">
                            <li>Ortodontia</li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- PERGUNTAS FREQUENTES -->
    <section id="faq" class="section">
        <div class="container">
            <h2>Perguntas frequentes</h2>

            <div class="accordion">
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Manual de cuidados pós-operatórios em Cirurgias Odontológicas</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Faça download do manual pelo link abaixo:</p>
                        <p>
                            <a class="btn btn--ghost" href="/assets/docs/pro_odonto_manualDecuidados.pdf"  target="_blank" rel="noopener noreferrer">
                                Manual de Cuidados Pós-Operatórios
                            </a>
                        </p>
                    </div>
                </details>

                <!-- Recomendações pós-clareamento -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Recomendações pós-clareamento dentário</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <ul class="list">
                            <p>Independentemente da técnica utilizada (clareamento caseiro supervisionado ou de
                                consultório) é necessário seguir algumas orientações para a longevidade do resultado
                                obtido. Deve-se evitar (pelo menos 1 semana após o claremaneto) alimentos e bebidas com
                                corantes ou de cores fortes, porque o processo de oxigenação promove desmineralização do
                                esmalte, assim ele fica pororso, apresentando-se como uma esponja, propenso a absorver
                                pigmentos de alimentos, bebidas e do cigarro. O efeito do clareamento dental tem duração
                                variada, mas na maioria das vezes a cor “satisfatória” pode ficar de um a três anos.
                                Pessoas que fizerem uso de produtos com pigmentos necessitam de um tratamento de reforço
                                a cada seis meses. Para pessoas que tem uma exposição menor às substâncias que causam
                                manchas, esses retoques são menos frequentes. Além disso, uma higiene bucal completa
                                poderá ajudar a manter seus dentes claros e saudáveis.
                                Outro fato importante é a sensibilidade dentinária. Alguns pacientes podem apresentar
                                sensibilidade durante ou após o tratamento. Às vezes a penetração do peróxido (um agente
                                ativo do gel clareador) no tecido da polpa causa sua inflamação (a polpa é conhecida
                                como “nervo” do dente). Ou ainda pode ocorrer a desidratação do dente por conta da sua
                                exposição a uma temperatura elevada durante um longo período (procedimento comum do
                                clareamento). Por isso um planejamento prévio é muito importante.</p>
                            <p>Para ajudar a diminuir ou evitar a sensibilidade:</p>
                            <li><span>•</span><span> Evite alimentos ácidos durante o clareamento. Durante qualquer
                                    tratamento de clareamento, a fina camada de proteína que protege o dente é removida,
                                    o esmalte fica exposto e vulnerável a certos alimentos. Modifique sua dieta
                                    ligeiramente para evitar alimentos com o pH ácido durante seu tratamento.</span>
                            </li>
                            <li><span>•</span><span>Anti-inflamatórios como Ibuprofeno podem reduzir a sensibilidade. Se
                                    tomado 1 hora antes do clareamento, podem reduzir a irritação e a sensibilidade. Mas
                                    atenção, consulte seu médico antes de ingerir qualquer medicamento.</span></li>
                            <li><span>•</span><span>Também é importante, caso seja um clareamento caseiro
                                    supervisionado, seguir rigorosamente as orientações do dentista. Respeite as
                                    instruções, a forma de aplicar e o tempo que o gel clareador deverá ficar em contato
                                    com os dentes. Além disso, é importante que se enxague a boca com bastante água após
                                    o clareamento. Como a maioria dos produtos clareadores são um pouco ácidos, enxaguar
                                    a boca com bastante água ajuda a restabelecer o nível adequado do pH bucal, o que
                                    auxilia na recuperação e diminuição da sensibilidade.</span></li>
                            <p>E lembre-se, como em todo tratamento, é necessário um planejamento prévio, pois as
                                restaurações e tratamentos protéticos antigos não são clareados. Portanto, se for
                                realizar um tratamento de clareamento, é interessante também mudar as resinas antigas.
                            </p>
                        </ul>
                    </div>
                </details>

                <!-- Prevenir x remediar -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Por que prevenir é melhor do que remediar?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Essa é a palavra que todo ser humano deve ter em mente quando se pensa em saúde. O cuidado
                            anual ou semestral com a saúde é essencial para todos e deve ser uma obrigação, nós temos
                            que parar com a falta de tempo ou preguiça e realizar o check up seguindo as orientações dos
                            médicos e dentistas.
                            Isso é fruto, em parte, culpa de nós profissionais dentistas, falo isso, por ver a
                            quantidade de pacientes chegarem até nós sem nunca ninguém ter explicado a eles o valor do
                            check up periódico. Ou seja, o cliente termina o tratamento odontológico, o dentista não
                            explica que ele tem que voltar para a manutenção do mesmo, e também nunca liga para avisar
                            que esta na hora do retorno para o atendimento.
                            Em outra parte, a culpa é do paciente, que apesar do dentista avisar da revisão, ligar para
                            poder marcar, o paciente nunca retorna para a consulta de prevenção.</p>
                        <p>A prevenção é melhor por 3 fatores básicos:</p>
                        <ul class="list">
                            <li><span>•</span><span>É mais barato</span></li>
                            <li><span>•</span><span>Causa menos desconforto</span></li>
                            <li><span>•</span><span>O tratamento é bem menor</span></li>
                        </ul>
                        <p>Esse questionamento é de fácil entendimento. Quando você realiza consultas de manutenção ou
                            revisão nos espaços de tempo definidos pelo dentista, podemos detectar uma cárie inicial que
                            se não fosse pela prevenção, iria aumentar de tamanho com o tempo.
                            Com isso, ao invés de tratar uma cárie grande, com possibilidade de fazer canal, iremos
                            tratar uma cárie pequena. Portanto, ficaria mais barato (não teríamos o tratamento
                            endodôntico), seria feito em menos tempo (uma consulta apenas) e a dor e o desconforto seria
                            bem menor.</p>
                    </div>
                </details>

                <!-- Clareamento enfraquece os dentes? -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Clareamento enfraquece os dentes?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>O clareamento consiste em uma reação química. O gel clareador age no pigmento que ocasiona o
                            escurecimento dental. Esse processo não é abrasivo e não afeta a estrutura dos dentes.</p>
                    </div>
                </details>

                <!-- Por que os dentes escurecem? -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Por que os dentes escurecem?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Existem muitos fatores que podem afetar a cor e a aparência dos dentes. Algumas pessoas já
                            nascem com <strong>dentes amarelados</strong> naturalmente devido a uma predisposição
                            genética. Os dentes
                            também se tornarão mais amarelos e cinzentos com o passar dos anos.
                            Existem vários fatores que provocam a alteração de cor nos dentes, deixando os
                            <strong>dentes
                                escuros e manchados</strong> com o passar do tempo. Estes podem ser divididos em duas
                            categorias, ou
                            fatores extrínsecos e intrínsecos. <br>
                            Dentes com manchas extrínsecas, são afetados por substâncias que se acumulam na sua
                            superfície, como resultado de anos do consumo de café, chá, mate, vinho tinto, refrigerantes
                            cola, alguns sucos de frutas, alimentos altamente pigmentados e, claro, o uso do tabaco,
                            tornando os dentes escuros e manchados. O acúmulo de cálculo dental, também conhecido como
                            tártaro (película de bactérias que se calcificam), também tornará os dentes amarelados.
                            Quando o consumo dessas substâncias for moderado, através da correta escovação dos dentes e
                            o uso sistemático do fio dental as manchas superficiais dos dentes podem ser evitadas.
                            Quando as manchas extrínsecas já estiverem instaladas, uma apropriada profilaxia oral,
                            realizada pelo dentista, associada a técnicas de clareamento dental serão aplicadas.
                            Dentes com manchas intrínsecas ocorrem quando o próprio dente desencadeia a sua
                            descoloração, porém de dentro para fora. Quando a criança necessita da administração de
                            certos antibiótico na mesma época em que os dentes permanentes estão em formação, há grande
                            chance de que estes se combinem quimicamente, deixando a dentina profundamente impregnada.
                            Com isso, desenvolvem dentes com uma coloração amarelo escuro, ou dentes com uma faixa
                            amarronzada em torno de cada elemento afetado. <br>
                            A ingestão excessiva de flúor durante a formação dos dentes pode resultar em fluorose, que é
                            evidente a partir de pontos brancos ou amarronzados. <br>
                            Além disso, o <strong>traumatismo ocorrido em um dente pode resultar em uma mudança de
                                cor</strong> na
                            profundidade deste de forma isolada, como resultado da lesão e sangramento interno da polpa
                            dental, fazendo com que este se destoe dos demais.
                        </p>
                    </div>
                </details>

                <!-- Fluorose -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>O que é fluorose? E como evitá-la?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Flúor é um mineral natural presente em muitas fontes de água do Brasil. Pesquisas mostram que
                            o flúor não apenas reduz cárie em adultos e crianças, como também ajuda a reparar a cárie
                            dentária em estágios iniciais, mesmo antes de ser visível. <br>
                            Mas o excesso de ingestão de flúor durante as escovações também gera um problema conhecido
                            como fluorose. A fluorose nada mais é do que é a intoxicação por ingestão em excesso de
                            flúor, uma substância muito saudável se usada em contato com o dente, mas muito tóxica se
                            ingerida. <br>
                            A fluorose começa a atacar os dentes na infância, até os 10 anos, quando eles ainda estão em
                            formação, escondidos sob a gengiva. Num primeiro estágio, aparecem linhas brancas
                            percorrendo o dente no sentido horizontal. Numa segunda fase, as manchas se espalham e podem
                            ficar amareladas.</p>
                        <p>Mas, como saber se a quantidade de flúor que você e sua família ingerem está acima da
                            recomendável? Para prevenir a fluorose, siga estas dicas:</p>
                        <ul class="list">
                            <li><span>•</span><span>Ensine a criança a cuspir a pasta depois de escovar os dentes e a
                                    jamais
                                    comê-la. Um hábito que parece estranho, mas que muitas crianças têm. A ingestão de
                                    pasta
                                    de dente é o que mais contribui para a fluorose.
                                </span></li>
                            <li><span>•</span><span>Enquanto a crianças não desenvolve o hábito de cuspir a pasta,
                                    pode-se
                                    usar creme dental infantil sem flúor. Mas como ele é importante para prevenção da
                                    cárie,
                                    o ideal é desenvolver esse hábito o quanto antes.</span></li>
                            <li><span>•</span><span>Verifique se as aplicações de flúor na escola são realizadas por
                                    dentistas.
                                </span></li>
                            <li><span>•</span><span>Faça um acompanhamento preventivo com um dentista. Não tenha
                                    vergonha de
                                    tirar dúvidas sobre escovação e sobre que produtos usar.</span></li>
                            <li><span>•</span><span>Não se deve tomar suplementos de flúor, pois o mineral presente na
                                    água
                                    já é suficiente para o organismo. </span></li>
                            <li><span>•</span><span>Por fim, o governo também precisa fazer sua parte, fiscalizando a
                                    quantidade de flúor presente na água encanada.</span></li>
                        </ul>
                    </div>
                </details>

                <!-- Higiene bucal correta -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Como fazer a higiene bucal certa.</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Uma escovação adequada deve durar, no mínimo, dois minutos, isto é, 120 segundos! A
                            maioria dos adultos não chegam nem próximo a este tempo. Para ter uma idéia do tempo
                            necessário para uma boa escovação, use um relógio na próxima vez que escovar os dentes.
                            <br>
                            Escove-os com movimentos suaves e curtos, com especial atenção para a margem gengival,
                            para os dentes posteriores, difíceis de alcançar e para as áreas situadas ao redor de
                            restaurações e coroas.
                        </p>
                        <p>Concentre-se na limpeza de cada setor da boca, da seguinte maneira:</p>
                        <ul class="list">
                            <li><span>•</span><span>Segure a escova em um ângulo de 45 graus e escove com movimentos que
                                    vão da gengiva à ponta dos dentes.</span></li>
                            <li><span>•</span><span>Escove as superfícies internas dos dentes superiores e, depois, dos
                                    inferiores.</span></li>
                            <li><span>•</span><span>Em seguida, escove as superfícies de mastigação.</span></li>
                            <li><span>•</span><span>Para ter hálito puro, escove também a língua, local onde muitas
                                    bactérias ficam alojadas.</span></li>
                        </ul>
                        <p>A escova dental de cerdas macias é a melhor para a remoção da placa bacteriana e dos resíduos
                            de alimentos. As escovas com cabeças menores também são mais adequadas, porque alcançam
                            melhor todas regiões da boca, como, por exemplo, os dentes posteriores, mais difíceis de
                            alcançar.</p>
                        <p>Para o uso do fio dental, siga as instruções:</p>
                        <ul class="list">
                            <li><span>•</span><span>Puxe 18 a 24 cm de fio dental da caixa de fio dental.</span></li>
                            <li><span>•</span><span>Amarre as extremidades do fio dental em seus dedos indicador e
                                    médio.</span></li>
                            <li><span>•</span><span>Segure o fio dental de forma apertada em volta de cada dente em
                                    forma de ´´C``.</span></li>
                            <li><span>•</span><span>Mova o fio dental de volta e para frente em um movimento de empurrar
                                    e puxar, para cima e para baixo contra o lado de cada dente.</span></li>
                        </ul>
                        <p>O enxaguante bucal é coadjuvante da correta higienização, mas pode ajudar a retirar a placa
                            bacteriana de lugares em que a escova e o fio não conseguem chegar. <br>
                            Na sua primeira consulta, ensinamos e treinamos juntos, as técnicas de higiene bucal. Mas
                            fique à vontade, para tirar qualquer dúvida ou dificuldade em qualquer momento do seu
                            tratamento.</p>
                    </div>
                </details>

                <!-- Quando trocar a escova -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Quando devo trocar minha escova de dentes?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Troque sua escova de dentes a cada três meses ou quando perceber que ela começa a ficar
                            desgastada e com cerdas abertas. Além disso, é muito importante trocar de escova depois de
                            uma gripe ou resfriado para diminuir o risco de nova infecção por meio dos germes que aderem
                            às cerdas.</p>
                    </div>
                </details>

                <!-- Limpar e guardar escova -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Dicas de como limpar e guardar sua escova de dentes.</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A escova de dentes é um instrumento fundamental na higiene bucal, todos sabem disso. O que
                            muitas pessoas desconhecem é que elas podem se transformar em um reservatório de
                            micro-organismos com o potencial de transmitir doenças.<br>
                            A maneira com que você higieniza a sua escova depois do uso e o local de armazenamento são
                            fatores que fazem toda a diferença.
                        </p>
                        <p>Os cuidados que você deve ter com a sua escova:</p>
                        <ul class="list">
                            <li><span>•</span><span>Lave as mãos antes de escovar os dentes.</span></li>
                            <li><span>•</span><span>Depois de usar a escova de dentes, lave-a com bastante água. E bata
                                    para retirar o excesso de água.</span></li>
                            <li><span>•</span><span>Pelo menos uma vez ao dia (à noite) borrife a área de cerdas com um
                                    antisséptico bucal.</span></li>
                            <li><span>•</span><span>Guarde-a na vertical em um porta-escova, aberto que impeça o contato
                                    das cerdas de escovas diferentes e longe de fontes de contaminação.</span></li>
                            <li><span>•</span><span>Se possível dentro do armário (de preferência que não seja
                                    abafado).</span></li>
                            <li><span>•</span><span>Trocar a escova, por uma nova pelo menos a cada três meses ou quando
                                    estas começarem a ficar desgastadas e com cerdas abertas.</span></li>
                            <li><span>•</span><span>Trocar de escova depois de um resfriado, dor de garganta,
                                    etc.</span></li>
                            <li><span>•</span><span>Para estojos de bolsa e viagem a troca.</span></li>
                            <p>Outras recomendações dizem a respeito ao local em que você guarda sua escova:</p>
                            <ul class="list">
                                <li><span>•</span><span>No caso dos banheiros, mantenha a tampa do vaso sanitário
                                        fechada quando não estiver em uso.</span></li>
                                <li><span>•</span><span>Prefira lixeiras com tampa e acionamento de pedal.</span></li>
                                <li><span>•</span><span>Para escovas que você usa na rua ou em viagens, a troca dessa
                                        escova deve ser mais frequente e sempre que possível, higienizar a escova, como
                                        recomendado acima e quando nunca guarda-la molhada.</span></li>
                            </ul>
                        </ul>
                    </div>
                </details>

                <!-- Prótese removível -->
                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Manutenção e cuidados com sua Prótese Removível</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A manipulação de uma prótese removível exige cuidados. <br>
                            É importante cuidar das dentaduras, para que estas durem.</p>
                        <p>Veja algumas dias a seguir:</p>
                        <ul class="list">
                            <li><span>•</span><span>Não deixe que as dentaduras sequem – Coloque-as em uma solução de
                                    imersão de limpeza de dentaduras. Nunca utilize água quente, o que pode fazer com a
                                    dentadura fique deformada.</span></li>
                            <li><span>•</span><span>Escove as dentaduras – Escovar as dentaduras diariamente removerá os
                                    alimentos e a placa dental, ajudando a prevenir manchas.</span></li>
                            <li><span>•</span><span>Cuide da sua boca – Escove a gengiva, a língua e palato todas as
                                    manhãs com uma escova de cerdas macias antes de inserir a dentadura. Isso estimula a
                                    circulação nos tecidos e ajuda na remoção de placa.</span></li>
                            <li><span>•</span><span>Consulte o dentista – Consulte seu dentista em caso de quebra,
                                    corte, rachaduras ou afrouxamento da dentadura. Não tente ajustá-la por conta
                                    própria – isso pode danificá-la de forma irreparável.</span></li>
                            <li><span>•</span><span></span></li>
                        </ul>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Problemas que a sua má higiene pode causar</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A medicina não reparava muito nela e a odontologia cuidava apenas dos problemas localizados.
                            Agora, as duas disciplinas se uniram para estudar a relação entre a saúde da boca e o que
                            acontece no restante do organismo. E vice-versa <br>
                            Os bons hábitos de higiene bucal previnem que as placas bacterianas se alojem nos dentes, já
                            que, além de causarem problemas neles e na gengiva, especialistas afirmam que doenças mais
                            graves do organismo podem estar relacionadas àquela camada também chamada de biofilme.</p>
                        <p>Problemas que podem ser causados ou agravados pela má saúde dental incluem:</p>
                        <ul class="list">
                            <li><span>•</span><span>doenças cardíacas</span></li>
                            <li><span>•</span><span>diabetes</span></li>
                            <li><span>•</span><span>bebês prematuros e com baixo peso ao nascer</span></li>
                            <li><span>•</span><span>doenças respiratórias.</span></li>
                            <li><span>•</span><span></span></li>
                        </ul>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Como limpar aparelho ortodôntico fixo</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A instalação do aparelho ortodôntico fixo e a presença de braquetes (peças coladas nos
                            dentes), bandas (anéis cimentados nos dentes), fios e demais acessórios fazem com que
                            aumentem as áreas que retêm os alimentos, provocando, assim, um maior acúmulo de placa
                            bacteriana. No entanto, um dos fatores de sucesso no tratamento ortodôntico é a higiene da
                            boca, por isso a correta limpeza do aparelho ortodôntico é muito importante.</p>
                        <p>Basta seguir alguns conselhos simples para manter a higiene necessária:</p>
                        <ul class="list">
                            <li><span>•</span><span>Escove os dentes em dois sentidos: de cima para baixo e depois de
                                    baixo para cima. Isso ajuda a retirar partículas de comida que pode estar presas nos
                                    bráquetes.</span></li>
                            <li><span>•</span><span>Em seguida, escove as superfícies de mastigação.</span></li>
                            <li><span>•</span><span>Se sentir necessidade, escove bráquetes mais sujos isoladamente.
                                    Para isso, pode utilizar uma escova dental de um único tufo pequeno de cerdas
                                    (escova unitufo).</span></li>
                            <li><span>•</span><span>A escova interdental pode ser usada para limpar por baixo do fio do
                                    aparelho, onde a escova tradicional não consegue chegar.</span></li>
                            <li><span>•</span><span>Quem usa aparelho pode usar o passa fio, uma “agulha” de plástico
                                    com um encaixe para o fio dental tradicional ou fio dental Super Floss da Oral B.
                                    Assim fica mais fácil desviar do aparelho e limpar entre os dentes e a gengiva. Tome
                                    cuidado para não forçar o fio metálico do aparelho com o fio dental. Lembre-se de
                                    usar o fio dental duas vezes em cada espaço: na primeira na gengiva encostada em um
                                    dente e na segunda vez entrando na gengiva encostada no dente vizinho. O limite da
                                    profundidade é definido pela resistência da própria gengiva.</span></li>
                            <li><span>•</span><span>Enxaguante bucal: ele é coadjuvante, mas pode ajudar a retirar a
                                    placa bacteriana de lugares em que a escova e o fio não conseguem chega.</span></li>
                            <p>Na sua primeira consulta, ensinamos e treinamos juntos, as técnicas de higiene bucal. Mas
                                fique à vontade, para tirar qualquer dúvida ou dificuldade em qualquer momento do seu
                                tratamento.</p>
                        </ul>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Dente siso sempre tem que extrair?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Muitos pacientes pergutam quando é necessário extrair os seus dentes do siso. Mas será que
                            esses dentes não possuem mesmo nenhuma função? Devem ser sempre extraídos? Para responder
                            essas perguntas, vamos conhecer um pouquinho mais sobre esses tão falados dentes do siso.
                            <br>
                            Eles são popularmente conhecidos como dentes do juízo, por nascerem por volta dos 17 a 20
                            anos de idade, e são os últimos dentes a nascer. Tecnicamente são chamados pelos dentistas
                            de terceiros molares. No total, podemos ter quatro dentes do siso: dois superiores e dois
                            inferiores, tanto do lado direito como do lado esquerdo. Mas há casos em que a pessoa nasce
                            sem o “germe dental”, isto é, sem a sementinha de um ou mais dentes do siso. <br>Não muito
                            raro, o dente não consegue erupcionar (“nascer”), ficando preso dentro do osso por falta de
                            espaço na arcada ou por estar totalmente na posição horizontal. Nesses casos dizemos que se
                            trata de um dente do siso incluso. Quando este dente permanece dentro do osso, pode produzir
                            reabsorções de dentes vizinhos, dores e, em alguns casos, a formação de cistos. <br>Há outra
                            situação onde os dentes erupcionam parcialmente e são chamados de dentes semi-inclusos.
                            Ficam mal posicionados na arcada, provocando apinhamentos dos outros dentes e dificuldade de
                            higienização, o que leva ao aparecimento de um tipo de inflamação gengival conhecida por
                            Pericoronarite. Isso gera muita dor para o paciente, além de inchaço e irritação local. Em
                            casos mais agudos, a dor pode irradiar, causando dores faciais, no ouvido, garganta e até
                            dores de cabeça. <br>Para maiores informações, pergunte ao seu dentista para que ele avalie
                            o posicionamento dos dentes do siso por meio de radiografias. Em muitos casos, eles podem
                            nascer bem posicionados, auxiliando na mastigação e na digestão dos alimentos. <br>Tire as
                            suas dúvidas e faça sempre consultas preventivas a cada seis meses com o seu dentista.
                        </p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Adulto pode fazer tratamento com aparelho ortodôntico?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Sim, os pacientes que possuem desajustes na posição dos dentes ou no tamanho dos ossos da
                            face, com consequente desarmonia muscular, devem ser submetidos ao tratamento ortodôntico,
                            mesmo quando em idade adulta. <br>
                            O descuido com a oclusão pode resultar em danos às estruturas de suporte dentário (gengiva e
                            osso), dores ou ruídos na articulação e até mesmo na perda de dentes.
                            Devemos lembrar que ano a ano cresce a expectativa de vida do brasileiro e, visto que todos
                            esses problemas são agravados com o aumento da idade, devemos corrigi-los o quanto antes,
                            para garantir uma velhice saudável. <br>
                            A diferença do tratamento entre crianças e adultos é o crescimento ósseo. Na infância os
                            resultados são mais previsíveis. Na fase adulta o movimento dos dentes deve ser mais lento e
                            com cuidados extras no planejamento. <br>
                            Mesmo assim, alguns adultos se sentem constrangidos em usar o sorriso "metálico". Para esses
                            pacientes existem algumas alternativas. Uma delas é o chamado aparelho estético, com
                            braquetes brancos, dentre outras opções mais discretas.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>O que causa a afta? O que fazer e como evita-lás.</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Sim, os pacientes que possuem desajustes na posição dos dentes ou no tamanho dos ossos da
                            face, com consequente desarmonia muscular, devem ser submetidos ao tratamento
                            ortodôntico,mesmo quando em idade adulta.<br>
                            O descuido com a oclusão pode resultar em danos às estruturas de suporte dentário (gengiva e
                            osso), dores ou ruídos na articulação e até mesmo na perda de dentes.<br>
                            Devemos lembrar que ano a ano cresce a expectativa de vida do brasileiro e, visto que todos
                            esses problemas são agravados com o aumento da idade, devemos corrigi-los o quanto antes,
                            para garantir uma velhice saudável.<br> A diferença do tratamento entre crianças e adultos é
                            o crescimento ósseo. Na infância os resultados são mais previsíveis. Na fase adulta o
                            movimento dos dentes deve ser mais lento e com cuidados extras no planejamento.<br>
                            Mesmo assim, alguns adultos se sentem constrangidos em usar o sorriso "metálico". Para esses
                            pacientes existem algumas alternativas. Uma delas é o chamado aparelho estético, com
                            braquetes brancos, dentre outras opções mais discretas.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Você sabe o que é DTM?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A estrutura que liga a mandíbula ao o crânio, recebe o nome de Articulação Temporomandibular
                            (ATM). Quando essa articulação não funciona direito, estalidos (cliques) e crepitações
                            (barulho como se existisse areia nos ouvidos) são comuns. Essas são algumas alterações que
                            podem ser classificadas como uma DTM – Disfunção Temporo Mandibular.<br>
                            As ATM também podem não se movimentar direito, causando limitação na abertura da boca. É
                            preciso descobrir as possíveis causas e traçar um planejamento com posterior tratamento para
                            suavizar ou eliminar os problemas dessa articulação. Consulte seu dentista para uma consulta
                            de avaliação.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Preciso colocar aparelho, mas não quero ficar com sorriso metálico. Existe outra opção mais
                            discreta?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Embora seja o mais conhecido dos Aparelhos Ortodônticos fixos, o aparelho metálico é bastante
                            eficiente e tem oferecido uma boa alternativa para as pessoas que não priorizam a estética,
                            e é muito usados em crianças, adolescentes e adultos. O aparelho ortodôntico tradicional,
                            que é prateado, pequeno é utilizado para tratar a maioria dos problemas comuns da
                            Ortodontia, e com muita eficiência.<br>
                            Vale lembrar que cada aparelho ortodôntico tem sua indicação própria e deve ser realizada
                            por um Especialista em Ortodontista, que saberá indicar o melhor tipo de aparelho para cada
                            má-oclusão, sejam os metálicos ou os estéticos.<br>
                            Os aparelhos estéticos representam uma alternativa para os pacientes que não querem ter um
                            sorriso metálico. A maioria dos aparelhos estéticos é feita de cerâmica, o que confere a
                            cada tipo, características únicas, que devem ser levadas em consideração na hora da
                            escolha.<br>
                            A Cerâmica ou Porcelana é um material bastante resistente e os braquetes raramente se
                            descolam, quebram ou tem sua cor alterada com o tempo. No entanto, com pouca translucidez,
                            apresentando uma coloração mais opaca.<br>
                            A Safira apresenta um resultado estético superior ao dos outros materiais com um aspecto
                            translúcido que deixa o aparelho mais discreto ainda. São muito resistentes ao descolamento,
                            quebra e alteração de cor com o transcorrer do tempo.<br>
                            Converse com seu Ortodontista, para saber a melhor opção para o seu caso.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Entenda sobre a herpes na boca.</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>O herpes labial é uma infecção da boca e dos lábios provocada por um vírus chamado Herpes
                            simplex vírus tipo 1. As suas lesões são típicas e se caracterizam por pequenas bolhas
                            agrupadas que surgem no lábio do paciente infectado. Essas bolhas são dolorosas e se rompem
                            após alguns dias, deixando pequenas crostas em seu lugar. <br>
                            As crises de herpes labial costumam durar menos de 7 dias e são recorrentes, reaparecendo
                            sempre que o sistema imunológico do paciente sofre algum estresse. Enquanto houver bolhas, o
                            paciente permanece sendo contagioso. Quando todas as lesões secam e viram crostas, a chance
                            do paciente infectar alguém se reduz bastante, apesar de não se tornar totalmente nula.
                            Mesmo na fase assintomática, alguns pacientes continuam a apresentar amostras do vírus na
                            sua cavidade oral, servindo como fonte de propagação do vírus. <br>
                            O Herpes simplex vírus tipo 1 pode acometer outras regiões da pele, os olhos, o fígado e até
                            o sistema nervosos central, mas na imensa maioria dos casos, ele fica mesmo restrito à
                            região da boca. <br>
                            Os tratamentos existentes até o momento conseguem tratar as crises de herpes simples, mas
                            são incapazes de atacar o “santuário” do vírus no gânglio nervoso de forma a eliminá-lo de
                            vez do organismo. O objetivo do tratamento é abreviar as crises e aliviar as dores. Os
                            antivirais, medicamentos por via oral são mais efetivos que as pomadas ou cremes. <br>
                            O ideal é procurar um médico e conversar com ele sobre o seu caso.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Entenda sobre mau hálito.</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A maioria das pessoas não sabe que tem Halitose (o famosos, mau hálito). Alguns estudos
                            mostram que o número de pessoas com mau hálito chega a 50% da população adulta. Entre as
                            causas do mau hálito estão certos alimentos, condições de saúde e hábitos pessoais. Em
                            muitos casos, uma higiene dentária apropriada pode resolver o problema. <br>
                            Se as técnicas simples de higiene bucal não derem resultado, é aconselhável que você
                            consulte seu médico ou dentista para assegurar-se de que a causa do mau hálito não seja um
                            problema mais sério.</p>
                        <p>Mas algumas dicas podem ajudar:</p>
                        <ul class="list">
                            <li><span>•</span><span>Uma boa higienização da boca, com uso do fio-dental é necessária.
                                    Realize diariamente, após as refeições. Não se esqueça de escovar a língua.</span>
                            </li>
                            <li><span>•</span><span>Faça refeições regulares, se possível, a cada 4 horas, dando
                                    preferência a alimentos fibrosos, que estimulam a produção de saliva.
                                </span></li>
                            <li><span>•</span><span>Tomar bastante água. No mínimo, 2 litros de água por dia. (Aumenta a
                                    produção de saliva e hidrata o organismo.</span></li>
                            <li><span>•</span><span></span>Não utilize enxaguantes bucais com álcool, pois ressecam a
                                boca.</li>
                            <li><span>•</span><span>Evite o consumo excessivo de alimentos que possam alterar o odor do
                                    hálito (alimentos odoríferos), alimentos com alto teor de proteína e gordura animal
                                    (salame, mortadela, etc.); alimentos com alto teor de enxofre (repolho, couve flor,
                                    etc., além de alho e cebola crus ou em excesso).</span></li>
                            <li><span>•</span><span>Evitar o consumo excessivo de café e de bebidas alcoólicas,
                                    especialmente se estiver estressado (a) ou ansioso.</span></li>
                        </ul>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>O que são os Implantes de Carga Imediata?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Quando instalamos o implante dentário na arcada do paciente, precisamos aguardar um pouco
                            para que ele se integre ao osso. Ocorre quando as células ósseas presentes no osso,
                            agregam-se ao redor do implante, formando uma matriz óssea, que calcifica e adere-se à
                            superfície do mesmo. Uma vez integrado ao osso, podemos fixar um dente artificial (Prótese)
                            sobre o Implante, reestabelecendo assim, a função mastigatória e a estética. <br>
                            Acontece que esse processo de integração óssea leva um certo tempo para acontecer. Em torno
                            de 6 meses para implantes na maxila (arcada superior) e 4 meses para mandíbula. <br>
                            A técnica para a instalação Implante com Carga Imediata pode ser realizada quando a
                            quantidade a qualidade óssea estão normais e também quando os hábitos oclusais são
                            favoráveis a realização desse procedimento. O uso da “carga imediata” depende da avaliação
                            do Implantodontista e também das condições da arcada dentária do paciente.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>O que é cárie de mamadeira?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>A persistência na amamentação, seja ela natural ou artificial durante a madrugada, com grande
                            frequência e sem qualquer tipo de higiene, pode acarretar a chamada cárie de mamadeira ou
                            cárie rampante. É uma cárie aguda, agressiva, de evolução rápida e que provoca muita
                            sensibilidade (dor), podendo causar a destruição dos dentes de leite em um curto espaço de
                            tempo. É uma doença que pode afetar a criança no primeiro ano de vida. <br>
                            A causa desse tipo de cárie acontece da seguinte maneira: quando a criança adormece, o
                            número e a frequência das deglutições diminuem assim como o fluxo salivar, responsável por
                            banhar e proteger os dentes das bactérias. A associação desses elementos mais o tempo longo
                            em que a criança permanece dormindo, são suficientes para o enfraquecimento das superfícies
                            dentais. <br>
                            Para evitar a cárie de mamadeira os pais, se possível, não devem oferecer o leitinho da
                            madrugada ou antes de dormir. Esse é o momento de descanso da criança, ela não precisa
                            mamar; neste caso, ela estará sendo induzida a um hábito vicioso e nocivo, que poderá
                            prejudicar seus dentes (mesmo que sejam poucos), principalmente se for adicionado açúcar,
                            achocolatado ou mel. <br>
                            A limpeza da boca deve ser feita após cada mamada, seja ela no peito ou na mamadeira, com
                            gaze ou fralda embebida em água filtrada ou outra solução a ser prescrita pelo
                            Odontopediatra, caso a criança ainda não tenha os dentinhos. Atualmente, é preconizado o
                            início da escovação, com escova de dente, logo após o aparecimento dos primeiros dentinhos.
                            Para o bebê, a escova indicada, embora tenhamos poucas opções no mercado nacional, é uma
                            escova extra-macia. <br>
                            Converse com o Odontopediatra para entender melhor sobre essa doença e poder evitá-la que
                            ela ocorra.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Quando escovo os dentes, a minha gengiva sangra. Por que isso acontece?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Sorriso bonito é sinal de saúde e autoestima elevada. Está mais que comprovado o seu poder
                            nas relações profissionais e pessoais, por isso a importância em cuidar tanto da nossa boca.
                            <br>
                            Mas se você tem notado um sangramento na gengiva durante sua higiene, atenção! Isso é sinal
                            de uma gengivite. Por ser uma inflamação, a gengivite é causada pela presença da bactéria na
                            gengiva causando sangramento. Se a escovação está deficiente esse acúmulo de placa
                            bacteriana na superfície do dente vai causar o problema. Não dê espaço para essa inimiga
                            bucal e previna-se. <br>
                            Assim como para evitar qualquer problema bucal é necessário higiene bucal correta e diária,
                            com a gengivite não é diferente. É a sua limpeza que vai impedir que os sintomas apareçam na
                            sua boca. <br>
                            No caso de pessoas que fazem tratamento de gengivite mais generalizada devem ir ao
                            consultório do seu dentista com mais frequência, e não apenas de 6 em 6 meses como é
                            indicado para visitas de rotina. O dentista fará uma limpeza de toda placa dental, raspagem
                            sub e supragengival e, ainda, dará dicas de como deve ser feita a correta higiene com fio
                            dental e escovação e o determinará o tempo certo do seu retorno.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Minha dentadura não encaixa mais. É possível ter uma dentadura fixa?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Como sabemos, a população está ficando cada vez mais idosa, consequentemente alguns problemas
                            de saúde, como a bucal, têm aumentado. A perda total dos dentes por alguma razão, acompanha
                            este aumento. <br>
                            É de conhecimento também, que com o passar dos anos, as próteses totais (dentaduras),
                            substitutas dos dentes perdidos, começam a ficar instáveis, e não mais cumprem a função
                            correta da mastigação, levando o indivíduo a uma subnutrição, e em alguns casos, ao
                            afastamento do convívio social, muito importante nessa fase, causando até depressão. <br>
                            Hoje quando o paciente já se encontra na situação de extrações dos dentes restantes, já é
                            indicado implantes para sustentar uma prótese dentária. Os pacientes que possuem próteses
                            dentárias totais a algum tempo, são orientados a trocá-las por prótese sobre implantes,
                            também dependendo das condições gerais dos mesmos. <br>
                            A estabilidade e segurança das Próteses Totais sobre Implantes (dentaduras fixas),
                            propiciará uma condição de melhor alimentação, devolverá sua auto-estima e o colocará de
                            volta ao convívio social para fazer o que gosta com saúde. <br>
                            Converse com o seu dentista para avaliar as possibilidades para seu caso.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Grávidas podem fazer tratamento odontológico?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Já é conhecida a importância do pré-natal na área médica, valorizando a gestação quanto aos
                            cuidados da mãe e do bebê. Da mesma maneira, na Odontologia, a abordagem da criança a partir
                            da gestação se tornou incontestável e aumentam as chances do bebê ter saúde bucal. Este
                            cuidado possibilita que a grávida tenha uma microbiota compatível com saúde, diminuindo as
                            chances de transmissão vertical de microrganimos patogênicos da mãe para a criança. <br>A maior
                            dificuldade do pré-natal odontológico advém das crenças negativas que decorrem da associação
                            entre gravidez e visita ao Dentista, sendo a principal causa o medo de que o tratamento
                            odontológico possa ser perigoso ou prejudicial ao feto. Isto não é verdade, e é exatamente
                            por estar grávida que a mulher precisa dos cuidados do dentista. <br>
                            A gestante deve receber tratamento odontológico em qualquer período gestacional, embora o
                            segundo trimestre seja o momento mais oportuno, pois, nesta fase, a gestante se encontra num
                            período de maior estabilidade. <br>
                            Está provado em estudos que a periodontite na paciente gestante pode causar danos no
                            processo de gestação, como um parto prematuro, o nascimento de um bebê abaixo do peso e até
                            mesmo pré-eclâmpsia.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Meus dentes estão moles. Isso é normal?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>O dente mole em adultos é um sintoma de diversas condições bucais, mas em geral é causado por
                            doenças da gengiva. Por isso, é necessário consultar um dentista para o tratamento adequado.
                            <br>
                            Existem diversos problemas bucais que podem ter o dente mole como sintoma. <br>
                        <p>Conheça alguns deles:</p>
                        <p><strong>Trauma Oral</strong> </p>
                        Quando você é vítima de algum acidente e bate a boca, é possível que os ligamentos periodontais
                        que mantém as raízes dos dentes em seus devidos lugares estiquem. Cada dente possui milhares
                        desses ligamentos ao redor da raiz dos dentes, como se fossem molas ao redor de um trampolim.
                        Basta que eles se estiquem para que você comece a sentir o dente mole.<br>
                        <p><strong>Bruxismo</strong></p>
                        Esse é outro problema capaz de causar mobilidade nos dente. Quem tem bruxismo, durante a noite,
                        dorme com os dentes cerrados, e muitas vezes acaba movendo-os, raspando uns nos outros. Esses
                        movimentos involuntários que você faz durante a noite também podem afetar os ligamentos e as
                        raízes dos dentes. O resultado é que, ao acordar, talvez você sinta que algum de seus dentes
                        está mole, além de dores na musculatura da face, dentre outros sintomas. <br>
                        <p><strong>Periodontite</strong></p>
                        A periodontite ocorre quando a placa bacteriana começa a se desenvolver abaixo da linha da
                        gengiva, deixando-a suscetível a uma infecção. E, se essa infecção não for tratada, ela pode
                        evoluir e até mesmo destruir o tecido da gengiva, danificando os ligamentos periodontais e, por
                        consequência, causando dentes moles.<br>
                        É importante buscar ajuda profissional sempre que sentir seus dentes moles. <br>
                        Dependendo da causa, se não for tratada adequadamente é capaz de ocasionar, até mesmo, a
                        necessidade de extração do dente.</p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>O que acontece se os problemas ortodônticos não forem tratados?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Dentes mal posicionados podem facilitar o aparecimentos de cáries e de doenças periodontais
                            (problemas na gengiva, perda óssea em volta dos dentes), devido a dificuldade de uma boa
                            higienização quando não há um bom alinhamento. <br>
                            Dentes protuídos(para frente) são mais propensos a traumas e fraturas. <br>
                            Dentes desalinhados podem prejudicara autoestima do individuo. Dores musculares, dores na
                            face e outros problemas funcionais podem ocorrer devido à falta de tratamento ortodôntico.
                        </p>
                    </div>
                </details>

                <details class="accordion-item">
                    <summary class="accordion-trigger">
                        <h3>Existem alimentos que protegem dentes e genvivas?</h3>
                        <span class="accordion-icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="accordion-panel">
                        <p>Para ter os dentes saudáveis, escova, pasta de dente e fio dental são indispensáveis, mas
                            existem outros aliados que podem te auxiliar no dia a dia. <br>
                        <p>Conheça aqui alguns importantes para a sua saúde bucal:</p> <br>
                        <p><strong>Alimentos fibrosos</strong></p>
                        A mastigação de alimentos ricos em fibras, além de contribuir para a saúde gastrointestinal, tem
                        a capacidade de promover a autolimpeza dos dentes, evitando a formação de placa bacteriana, a
                        causadora de cáries e gengivite. Além disso, frutas como maçã e pêra podem substituir doces bem
                        açucarados, os principais responsáveis pelas cáries. <br>
                        <p><strong>Alimentos ricos em Vitamina C</strong></p>
                        A vitamina C diminui o sangramento das gengivas e diminuição da massa óssea, o que pode levar a
                        perda dos dentes. Mas é bom não exagerar no consumo de alimentos muito ácidos – como a laranja e
                        o abacaxi, ricos em vitamina C, que em excesso aumentam a chance de desmineralização e deixam o
                        dente mais poroso. <br>
                        <p><strong>Leite e derivados</strong></p>
                        O cálcio presente no leite e derivados dele é essencial para garantir ossos fortes e saudáveis.
                        E o mesmo vale para os dentes. O nutriente é parte da composição dos dentes e, em níveis
                        adequados, garante uma boa saúde a eles, principalmente durante a sua formação. Mas esses
                        alimentos não são a única fonte de cálcio. Folhas verdes escuras, como a couve, podem compensar
                        essa demanda, especialmente para quem não gosta ou não tolera a lactose. <br>
                        <p><strong>Água</strong></p>
                        O consumo de água é importante para eliminar detritos, açúcares e ácidos. Além disso, a água das
                        grandes cidades é fluoretada, que reforça a resistência do esmalte do dente. Quando ingerido
                        durante a formação dos dentes, o flúor torna os dentes muito mais resistentes à cárie por toda a
                        vida. <br>
                        Insira estes alimentos em sua dieta e colabore com a manutenção da sua saúde bucal!</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

    {{-- CONVÊNIO --}}
    <section id="convenios" class="section">
        <div class="container">
            <h2>Convênios</h2>
            <p class="lead">Atendemos os principais planos odontológicos e particulares.</p>
            <ul class="convenios-grid" aria-label="Lista de convênios atendidos">
                <li class="logo-tile">
                    <img src="/assets/img/convenios/amil.png" alt="Amil Dental" loading="lazy" decoding="async"
                        width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/bradesco.png" alt="Bradesco Dental" loading="lazy"
                        decoding="async" width="240" height="120">
                </li>
                <li class="logo-tile --boost">
                    <img src="/assets/img/convenios/odonto_empresa.png" alt="Odonto empresa" loading="lazy"
                        decoding="async" width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/sulamerica.png" alt="SulAmérica Odonto" loading="lazy"
                        decoding="async" width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/unimed.png" alt="Unimed Odonto" loading="lazy" decoding="async"
                        width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/odontoPrev.png" alt="OdontoPrev" loading="lazy" decoding="async"
                        width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/odonto_system.png" alt="OdontoSysten" loading="lazy"
                        decoding="async" width="240" height="120">
                </li>
                <li class="logo-tile">
                    <img src="/assets/img/convenios/hapvida.png" alt="HapVida" loading="lazy" decoding="async"
                        width="240" height="120">
                </li>
            </ul>
        </div>
    </section>

    {{-- AREA DO PACIENTE --}}
    <section id="autorizacao-protese" class="section alt">
        <div class="container">
            <h2>Acompanhamento de Prótese</h2>
            <p class="lead">Se sua prótese estiver aguardando autorização do convênio, você pode acompanhar o
                andamento por aqui.</p>

            <article class="card status-card">
                <div class="status-wrap">
                    <div class="status-copy">
                        <span class="badge">Em breve</span>
                        <h3 class="status-title">Veja o status da sua autorização</h3>
                        <p>Informe seus dados e acompanhe a análise do convênio, prazos e atualizações.</p>
                        <ul class="list">
                            <li><span>•</span><span>Requer: Número do <strong>CPF</strong>.</span></li>
                            <li><span>•</span><span>Veja também se sua prótese já chegou do laboratório.</span></li>
                        </ul>

                        <div class="status-cta">
                            <a class="btn btn--primary" href="" aria-disabled="true" title="Em breve">
                                Acompanhar minha autorização
                            </a>
                            {{-- <span class="hint">Rota ainda não implementada.</span> --}}
                        </div>
                    </div>

                    <!--  -->
                    <div class="status-media only-desktop">
                        <img src="/assets/img/ilustracoes/autorizacao-protese.png" alt="" role="presentation"
                            loading="lazy" decoding="async">
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- CONTATO -->
    <section id="contato" class="section alt">
        <div class="container grid grid--2">
            <div>
                <h2>Agende seu atendimento</h2>
                <p class="lead">Entre em contato pelos canais abaixo. Será um prazer atender você.</p>
                <ul class="list" role="list">
                    <li><span>📍</span>Rua da Independência, 25 – Nazaré, Salvador-BA</li>
                    <li><span>📞</span> <a href="tel:+557130333200">(71) 3033-3200</a></li>
                    <li><span>💬</span> <a href="https://wa.me/557199713200" target="_blank" rel="noopener">WhatsApp:
                            conversar agora</a></li>
                    <li><span>✉️</span> <a href="mailto:contato@pro-odonto.com.br">contato@pro-odonto.com.br</a></li>
                </ul>
            </div>
            <div class="stack">
                <article class="card map-card">
                    <h3 class="sr-only">Localização no mapa</h3>
                    <div class="map-wrap">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3518.322637432277!2d-38.51381542358728!3d-12.9799691272989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x71604ebd168d959%3A0x787f42c7f7110cf3!2sCl%C3%ADnica%20Odontol%C3%B3gica%20Pr%C3%B3%20Odonto%20Ltda!5e1!3m2!1spt-BR!2sbr!4v1761228569618!5m2!1spt-BR!2sbr"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="map-actions">
                        <a class="btn btn--primary"
                            href="https://www.google.com/maps/dir/?api=1&destination=Cl%C3%ADnica%20Odontol%C3%B3gica%20Pr%C3%B3%20Odonto%20Ltda%2C%20R.%20da%20Independ%C3%AAncia%2C%2025%20-%20Nazar%C3%A9%2C%20Salvador%20-%20BA"
                            target="_blank" rel="noopener">Traçar rota</a>
                        <a class="btn btn--ghost"
                            href="https://www.google.com/maps/place/Cl%C3%ADnica%20Odontol%C3%B3gica%20Pr%C3%B3%20Odonto%20Ltda%2C%20R.%20da%20Independ%C3%AAncia%2C%2025%20-%20Nazar%C3%A9%2C%20Salvador%20-%20BA"
                            target="_blank" rel="noopener">Abrir no Google Maps</a>
                    </div>
                </article>

                {{-- <article class="card">
                    <h3 class="sr-only">Acesso do profissional</h3>
                    <p><strong>Área do Dentista</strong></p>
                    <p>Profissionais da clínica acessam o sistema interno com CPF.</p>
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn--primary" style="margin-top:10px">Entrar no
                            sistema</a>
                    @endif
                </article> --}}
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="site">
        <div class="container" style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;">
            <div>© {{ date('Y') }} Pro-Odonto. Todos os direitos reservados.</div>
            <div>Feito com ❤ por Layla dos Santos Nascimento.</div>
        </div>
    </footer>
</body>
</html>
