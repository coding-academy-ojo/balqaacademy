<!DOCTYPE html>
<html lang="en" data-textdirection="ltr" class="bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Applicants - Orange Dashboard</title>
    <meta name="description" content="admin dashboard - registration process - coding academy by orange">
    <meta name="author" content="Marya Alzubi">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" crossorigin="anonymous"/>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        orange: {
                            50: '#fff4ed',
                            100: '#ffe5d4',
                            500: '#f16e00', // Orange Brand Color
                            600: '#cc5a00',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    
    <style>
        /* Custom overrides to make DataTables look modern */
        table.dataTable.no-footer { border-bottom: none !important; }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.25rem 0.75rem; margin-left: 0.5rem;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.25rem 1.5rem 0.25rem 0.5rem;
        }
         .oj-brand-logo {
            width: 36px; height: 36px;
            border-radius: 6px;
            object-fit: cover;
            display: inline-block;
            vertical-align: middle;
        }
    </style>
</head>

<body class="text-slate-800 antialiased selection:bg-orange-500 selection:text-white">

    <!-- Top Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard2025') }}" class="flex items-center gap-2">
                        <img src="https://assets.orange.com/medias/domain12751/media31/5638-uqehpq755w-preview.jpg" alt="Orange Jordan" class="oj-brand-logo">
                        <span style="font-weight:800;color:#1e293b;">Orange Coding Academy</span>
                    </a>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="hidden md:block">
                        <span class="text-sm font-medium text-slate-600 capitalize">
                            {{ Auth::guard('admin')->user()->fname }}
                        </span>
                    </div>
                    <div class="relative group">
                        <button class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 transition">
                            <i class="fas fa-user text-slate-600"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <a href="{{ route('admin.logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="block px-4 py-2 text-sm text-red-600 hover:bg-slate-50 rounded-xl m-1">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-[1600px] mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Applicants Management</h1>
                <p class="text-sm text-slate-500 mt-1">Review, filter, and manage student applications.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <form action="{{ route('file-import') }}" method="POST" enctype="multipart/form-data" class="flex gap-2">
                    @csrf
                    <a href="{{ route('file-export') }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 shadow-sm transition">
                        <i class="fas fa-download mr-1"></i> Export Data
                    </a>
                    <a href="{{ route('export.active.users') }}" target="_blank" class="px-4 py-2 text-sm font-medium text-white bg-orange-500 border border-transparent rounded-lg hover:bg-orange-600 shadow-sm shadow-orange-500/30 transition">
                        <i class="fas fa-file-excel mr-1"></i> Export Active Users
                    </a>
                </form>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Filter Sidebar -->
            <aside class="w-full lg:w-1/4 xl:w-1/5 shrink-0">
                <form method="post" action="{{route('users.filter')}}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 sticky top-24">
                    @csrf
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-slate-800">Filters</h2>
                        <button type="reset" class="text-xs text-orange-500 hover:text-orange-600 font-medium">Clear All</button>
                    </div>

                    <div class="space-y-4">
                        <!-- Application Status -->
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Application Status</label>
                            <select name="status" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                <option @if($status == "All") selected @endif value="">All</option>
                                <option @if($status == "submitted") selected @endif value="submitted">Fully Submitted</option>
                                <option @if($status == "in_progress") selected @endif value="in_progress">Partial Submitted</option>
                            </select>
                        </div>

                        <!-- Results -->
                        <div>
                          <label class="block text-xs font-medium text-slate-600 mb-1">Results</label>
    <select name="result_1" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
        <option @if($result_1 == "All") selected @endif value="">All</option>
        <option @if($result_1 == "accepted_1st")   selected @endif value="accepted_1st">✅ Accepted 1st Filtration</option>
        <option @if($result_1 == "rejected_pre")   selected @endif value="rejected_pre">❌ Rejected (Pre-Interview)</option>
        <option @if($result_1 == "accepted_final") selected @endif value="accepted_final">🏆 Accepted Final List</option>
        <option @if($result_1 == "rejected_final") selected @endif value="rejected_final">❌ Rejected Final List</option>
        <option @if($result_1 == "waitlist")       selected @endif value="waitlist">⏳ Waitlist</option>
    </select>
                        </div>

                        <!-- Nationality & Gender -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Nationality</label>
                                <select name="nationality" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option @if($nationality == "All") selected @endif value="">All</option>
                                    <option @if($nationality == "1") selected @endif value="1">Jordanian</option>
                                    <option @if($nationality == "0") selected @endif value="0">Non-Jordanian</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Gender</label>
                                <select name="gender" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option @if($gender == "All") selected @endif value="">All</option>
                                    <option @if($gender == "1") selected @endif value="1">Male</option>
                                    <option @if($gender == "0") selected @endif value="0">Female</option>
                                </select>
                            </div>
                        </div>

                        <!-- Birth Year & Commitment -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Birth Year</label>
                                <select name="year" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option value="" @if($year == "All") selected @endif>All</option>
                                    @for ($i = 1989; $i <= 2005; $i++)
                                        <option value="{{ $i }}" @if($year == $i) selected @endif>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Commitment</label>
                                <select name="commitment" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option @if($commitment == "All") selected @endif value="">All</option>
                                    <option @if($commitment == "1") selected @endif value="1">Committed</option>
                                    <option @if($commitment == "0") selected @endif value="0">Not</option>
                                </select>
                            </div>
                        </div>

                        <!-- Edu Level & Edu Bg -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Edu Level</label>
                                <select name="educational_level" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option @if($educational_level == "All") selected @endif value="">All</option>
                                    <option @if($educational_level == "high_school") selected @endif value="high_school">High School</option>
                                    <option @if($educational_level == "diploma") selected @endif value="diploma">Diploma</option>
                                    <option @if($educational_level == "high_diploma") selected @endif value="high_diploma">High Diploma</option>
                                    <option @if($educational_level == "bachelor") selected @endif value="bachelor">Bachelor</option>
                                    <option @if($educational_level == "master_degree") selected @endif value="master_degree">Master</option>
                                    <option @if($educational_level == "p.h.d") selected @endif value="p.h.d">Ph.D</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Edu Bg.</label>
                                <select name="educational_background" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option @if($educational_background == "All") selected @endif value="">All</option>
                                    <option @if($educational_background == "it_background") selected @endif value="it_background">IT</option>
                                    <option @if($educational_background == "non_it_background") selected @endif value="non_it_background">Non-IT</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Location & Account Status -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Location</label>
                                <select name="academy_location" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option value="">All</option>
                                    <option value="Balqa" {{ request('academy_location') === 'Balqa' ? 'selected' : '' }}>Balqa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Account</label>
                                <select name="active" id="active" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option value="">All</option>
                                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date Filters -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Created Year</label>
                                <select name="created_year" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option value="">All</option>
                                    @for ($y = 2020; $y <= now()->year; $y++)
                                        <option value="{{ $y }}" {{ request('created_year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Created Month</label>
                                <select name="created_month" class="w-full text-sm border border-slate-200 rounded-lg py-2 px-3 focus:ring-2 focus:ring-orange-500 outline-none transition">
                                    <option value="">All</option>
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ request('created_month') == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->format('M') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-4 bg-slate-900 text-white rounded-lg py-2.5 text-sm font-semibold hover:bg-slate-800 transition shadow-sm">
                            Apply Filters
                        </button>
                    </div>
                </form>
            </aside>

            <!-- Main Content Area -->
            <main class="w-full lg:w-3/4 xl:w-4/5 flex flex-col gap-6">
                
                <!-- Stats and Active Filters -->
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap items-center gap-4 justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 shrink-0">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Total Matches</p>
                            <h3 class="text-xl font-bold text-slate-900">{{ count($users) }} Applicants</h3>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-2 text-xs">
                        @if($status && $status != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Status: {{ $status }}</span> @endif
                        
                        @if($nationality != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Nat: {{ $nationality == 1 ? 'Jordanian' : 'Non-Jordanian' }}</span> @endif
                        
                        @if($gender != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Gender: {{ $gender == 1 ? 'Male' : 'Female' }}</span> @endif
                        
                        @if($year && $year != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Birth Yr: {{ $year }}</span> @endif
                        
                        @if($commitment != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Committed: {{ $commitment == 1 ? 'Yes' : 'No' }}</span> @endif
                        
                        @if($educational_background && $educational_background != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Edu Bg: {{ $educational_background }}</span> @endif
                        
                        @if($educational_level && $educational_level != 'All') <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded-md border border-slate-200">Edu Level: {{ $educational_level }}</span> @endif
                    </div>
                </div>

                <!-- Table Container -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto p-5">
                        <table class="w-full text-left border-collapse zero-configuration">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-semibold rounded-tl-xl w-16">#</th>
                                    <th class="p-4 font-semibold">Applicant</th>
                                    <th class="p-4 font-semibold">Education Level</th>
                                    <th class="p-4 font-semibold">Location</th>
                                    <th class="p-4 font-semibold">Status / Result</th>
                                    <th class="p-4 font-semibold text-center">State</th>
                                    <th class="p-4 font-semibold rounded-tr-xl text-center">Action</th>
                                </tr>
                            </thead>
                            <tdoby class="text-sm divide-y divide-slate-100">
                                @forelse($users as $user)
                                    <tr class="hover:bg-slate-50/50 transition duration-150">
                                        <td class="p-4 text-slate-500">{{ $user->id }}</td>
                                        
                                        <td class="p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                                    <i class="fas fa-user text-slate-400 text-xs"></i>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-slate-900 capitalize">{{ $user->en_first_name }}</p>
                                                    <p class="text-xs text-slate-500">Born {{ $user->year }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="p-4 text-slate-600">
                                            @php
                                                $levelLabels = [
                                                    'high_school' => 'High School',
                                                    'diploma' => 'Diploma',
                                                    'high_diploma' => 'High Diploma',
                                                    'bachelor' => 'Bachelor',
                                                    'master_degree' => 'Master Degree',
                                                    'ph.d.' => 'Ph.D',
                                                    'p.h.d' => 'Ph.D'
                                                ];
                                            @endphp
                                            {{ $levelLabels[$user->educational_level] ?? '-' }}
                                        </td>
                                        
                                        <td class="p-4 text-slate-600 capitalize">
                                            {{ $user->academy_location ?? '-' }}
                                        </td>
                                        
                                        <td class="p-4">
                                            @php
                                             $statusBadges = [
                                                 'in_progress' => ['class' => 'bg-yellow-100 text-yellow-800', 'text' => 'In Progress'],
                                                 'submitted' => ['class' => 'bg-blue-100 text-blue-800', 'text' => 'Submitted'],
                                                 'accepted' => ['class' => 'bg-emerald-100 text-emerald-800', 'text' => 'Success'],
                                                 '1. Accepted – 1st Filtration – Orange' => ['class' => 'bg-emerald-100 text-emerald-800', 'text' => 'Accepted (1st Filtration)'],
                                                 '2. Maybe – 1st Filtration – Orange' => ['class' => 'bg-yellow-100 text-yellow-800', 'text' => 'Maybe (1st Filtration)'],
                                                 '3. Rejected – Age – Orange' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Rejected (Age)'],
                                                 '4. Rejected – 1st Filtration – Orange' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Rejected (1st Filtration)'],
                                                 '5. Accepted – Pre Final List – Simplon' => ['class' => 'bg-emerald-100 text-emerald-800', 'text' => 'Accepted (Pre Final)'],
                                                 '6. Accepted – Final List – Simplon' => ['class' => 'bg-emerald-100 text-emerald-800', 'text' => 'Accepted (Final List)'],
                                                 '7. Rejected – Test Result (Sololearn + English) - Simplon' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Rejected (Test)'],
                                                 '8. Rejected – Motivational Qs – Simplon' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Rejected (Motivation)'],
                                                 '9. Accepted – 50 Students After Interviews – Orange' => ['class' => 'bg-emerald-100 text-emerald-800', 'text' => 'Accepted (After Int.)'],
                                                 '10. Maybe – Final List After Interviews - Orange' => ['class' => 'bg-yellow-100 text-yellow-800', 'text' => 'Maybe (After Int.)'],
                                                 '11. Rejected – Final List After Interviews - Orange' => ['class' => 'bg-red-100 text-red-800', 'text' => 'Rejected (After Int.)'],
                                             ];
                                             $badgeInfo = $statusBadges[$user->status] ?? ['class' => 'bg-slate-100 text-slate-800', 'text' => Str::limit($user->status, 25)];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium {{ $badgeInfo['class'] }}">
                                                {{ $badgeInfo['text'] }}
                                            </span>
                                        </td>
                                        
                                        <td class="p-4 text-center">
                                            @if($user->active)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Inactive
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td class="p-4 text-center">
                                            <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-orange-500 hover:bg-orange-50 transition" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-12 text-center text-slate-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <i class="fas fa-inbox text-4xl text-slate-300 mb-3"></i>
                                                <p class="text-base font-medium text-slate-700">No applicants found</p>
                                                <p class="text-sm">Try adjusting your filters to see more results.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script>
        // Initialize Minimal DataTables 
        $(document).ready(function () {
            $('.zero-configuration').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                info: true,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                language: {
                    search: "",
                    searchPlaceholder: "Search applicants...",
                    lengthMenu: "Show _MENU_",
                }
            });
        });

        // SweetAlert Notifications
        @if(session('status_store'))
            swal({ title: "{{session('status_store')}}", icon: "success", button: "OK" });
        @endif
        @if(session('status_update'))
            swal({ title: "{{session('status_update')}}", icon: "success", button: "OK" });
        @endif
        @if(session('status_destroy'))
            swal({ title: "{{session('status_destroy')}}", icon: "error", button: "OK" });
        @endif
    </script>
</body>
</html>