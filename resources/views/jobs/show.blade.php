<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white dark:text-white leading-tight">
            Detail Lowongan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg border border-gray-200 dark:border-gray-700">
                
                <div class="p-6 md:p-8 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                        
                        <div class="flex-shrink-0">
                            @if($job->logo)
                                <div class="w-32 h-32 bg-white rounded-xl shadow-sm border border-gray-200 dark:border-gray-600 p-2 flex items-center justify-center">
                                    <img src="{{ asset('storage/' . $job->logo) }}" class="max-w-full max-h-full object-contain">
                                </div>
                            @else
                                <div class="w-32 h-32 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center text-gray-400 font-bold border border-gray-200 dark:border-gray-600">
                                    No Logo
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-1 text-center md:text-left w-full">
                            <h1 class="text-2xl md:text-3xl font-extrabold text-white dark:text-white leading-tight mb-2">
                                {{ $job->title }}
                            </h1>
                            <p class="text-xl text-indigo-600 dark:text-indigo-400 font-bold mb-4">
                                {{ $job->company }}
                            </p>
                            
                            <div class="flex flex-wrap justify-center md:justify-start gap-3 text-sm text-gray-600 dark:text-gray-300">
                                <span class="flex items-center bg-gray-100 dark:bg-gray-700 px-3 py-1 rounded-full">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> 
                                    {{ $job->location }}
                                </span>
                                <span class="flex items-center bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 px-3 py-1 rounded-full border border-green-200 dark:border-green-800">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 
                                    Rp {{ number_format($job->salary ?? 0) }}
                                </span>
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold dark:bg-blue-600 dark:text-white uppercase tracking-wide border dark:border-blue-500">
                                    {{ $job->job_type }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-6 md:p-8 text-white dark:text-gray-300 leading-relaxed whitespace-pre-line border-b border-gray-200 dark:border-gray-700 text-base md:text-lg">
                    <h3 class="text-xl font-bold mb-4 text-white dark:text-white ">
                        Deskripsi Pekerjaan
                    </h3>
                    @if($job->description)
                        {{ $job->description }}
                    @else
                        <p class="text-gray-500 italic">Deskripsi pekerjaan belum tersedia.</p>
                    @endif
                </div>

                <div class="p-6 md:p-8 bg-gray-50 dark:bg-gray-700/30">
                    @if(Auth::check() && Auth::user()->role === 'user')
                        <h3 class="text-lg font-bold mb-4 text-white dark:text-white">
                            Tertarik? Kirim Lamaran Sekarang
                        </h3>
                        
                        @if(session('error'))
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 dark:bg-red-900 dark:text-red-100 px-4 py-3 rounded relative">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if(session('success'))
                            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 dark:bg-green-900 dark:text-green-100 px-4 py-3 rounded relative">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class=" text-white flex flex-col gap-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Upload CV (Format PDF, Maks 2MB)
                                </label>

                                <input type="file" name="cv" required accept=".pdf" 
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400
                                    file:mr-4 file:py-2.5 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-600 file:text-white
                                    hover:file:bg-indigo-700
                                    cursor-pointer border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                    <span>Kirim Lamaran</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                </button>
                            </div>
                        </form>

                    @elseif(Auth::check() && Auth::user()->role === 'admin')
                        <div class="flex flex-col items-center gap-3 text-gray-500 text-sm">
                            <p>Anda login sebagai Admin.</p>
                            
                            <div class="flex gap-4">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('jobs.edit', $job->id) }}" class="text-indigo-500 font-bold hover:underline inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Edit Lowongan
                                </a>

                                <span class="text-gray-300">|</span>

                                {{-- Tombol Export Excel--}}
                                <a href="{{ route('applications.exportJob', $job->id) }}" class="text-green-600 font-bold hover:underline inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Export Pelamar (.xlsx)
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-800">
                            <p class="text-indigo-800 dark:text-indigo-200">
                                Silakan <a href="{{ route('login') }}" class="font-bold underline hover:text-indigo-600">Login</a> untuk melamar pekerjaan ini.
                            </p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>