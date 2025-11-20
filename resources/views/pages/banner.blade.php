@extends('layouts.master')

@section('content')
<!-- Page-content -->
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        <!-- Hero Banner Section -->
        <h1 class="text-2xl font-semibold mb-6">Edit Hero Section / Banner</h1>

        <form action="{{ route('hero-banner.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Grid for Left (Preview) and Right (Form) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Left Column (Preview) -->
                <div class="col-span-1 p-6 bg-gray-50 rounded-md shadow-lg">
                    <h2 class="text-2xl font-semibold text-center">{{ $banner->title }}</h2>
                    <p class="text-lg text-center">{{ $banner->subtitle }}</p>
                    <p class="text-center mb-4">{{ $banner->description }}</p>
                    <img src="{{ asset($banner->image) }}" alt="Hero Banner Image" class="mt-2 max-w-xs mx-auto rounded-md">
                    <div class="text-center mt-4">
                        <a href="{{ $banner->button_link }}" class="btn mt-4 px-6 py-3 bg-indigo-600 text-black rounded-md hover:bg-indigo-700 transition duration-300">{{ $banner->button_text }}</a>
                    </div>
                </div>

                <!-- Right Column (Form for Editing) -->
                <div class="col-span-1">
                    <h3 class="text-xl font-semibold mb-4">Edit Banner</h3>

                    <div class="space-y-6">
                        <!-- Title Field -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" id="title" name="title" value="{{ $banner->title }}" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter title" required>
                        </div>

                        <!-- Subtitle Field -->
                        <div>
                            <label for="subtitle" class="block text-sm font-medium text-gray-700">Subtitle</label>
                            <input type="text" id="subtitle" name="subtitle" value="{{ $banner->subtitle }}" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter subtitle">
                        </div>

                        <!-- Description Field -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea id="description" name="description" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter description">{{ $banner->description }}</textarea>
                        </div>

                        <!-- Image Field -->
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                            <input type="file" id="image" name="image" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Button Text Field -->
                        <div>
                            <label for="button_text" class="block text-sm font-medium text-black-700">Button Text</label>
                            <input type="text" id="button_text" name="button_text" value="{{ $banner->button_text }}" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter button text">
                        </div>

                        <!-- Button Link Field -->
                        <div>
                            <label for="button_link" class="block text-sm font-medium text-gray-700">Button Link</label>
                            <input type="text" id="button_link" name="button_link" value="{{ $banner->button_link }}" class="mt-1 p-3 w-full border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter button link">
                        </div>

                        <div>
                             <div class="flex justify-center gap-2 mt-6">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-md shadow-md hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 transition duration-300 ease-in-out bg-dblue">Update Banner</button>
            </div>
                        </div>
                    </div>
                </div>

            </div>

          
           
        </form>
    </div>
</div>
<!-- End Page-content -->
@endsection
