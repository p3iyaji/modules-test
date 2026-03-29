            <aside :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
                class="bg-sidebar text-sidebar-foreground border-r border-gray-200 dark:border-gray-700 sidebar-transition overflow-hidden">
                <!-- Sidebar Content -->
                <div class="h-full flex flex-col">
                    <!-- Sidebar Menu -->
                    <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
                        <ul class="space-y-1 px-2">
                            <!-- Dashboard -->
                            <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon='fas-house'
                                :active="request()->routeIs('dashboard*')">Dashboard</x-layouts.sidebar-link>

                                @if(
    Gate::check('viewAny', \Modules\StudentAdmission\Models\Application::class) ||
    Gate::check('viewAny', \Modules\StudentAdmission\Models\Student::class) ||
    Gate::check('viewAny', \Modules\StudentAdmission\Models\Course::class)
)
                            <!-- Student Admissions -->

                            <x-layouts.sidebar-two-level-link-parent title="Student Admissions" icon="fas-house"
                                :active="request()->routeIs('studentadmission*')">
                                @can('viewAny', \Modules\StudentAdmission\Models\Application::class)
                                <x-layouts.sidebar-two-level-link href="{{ route('studentadmission.applications.index') }}" icon='fas-house'
                                    :active="request()->routeIs('studentadmission.applications*')">Applications</x-layouts.sidebar-two-level-link>
                                @endcan

                                @can('viewAny', \Modules\StudentAdmission\Models\Course::class)
                                <x-layouts.sidebar-two-level-link href="{{ route('studentadmission.courses.index') }}" icon='fas-house'
                                    :active="request()->routeIs('studentadmission.courses*')">Courses</x-layouts.sidebar-two-level-link>
                                @endcan

                                @can('viewAny', \Modules\StudentAdmission\Models\Student::class)
                                <x-layouts.sidebar-two-level-link href="{{ route('studentadmission.students.index') }}" icon='fas-house'
                                    :active="request()->routeIs('studentadmission.students*')">Students</x-layouts.sidebar-two-level-link>
                                @endcan
                            </x-layouts.sidebar-two-level-link-parent>

                           @endif

                            @if(
    Gate::check('viewAny', \Modules\Exams\Models\Exam::class) ||
    Gate::check('viewAny', \Modules\Exams\Models\Grade::class)
)
                                <!-- Exams -->

                                <x-layouts.sidebar-two-level-link-parent title="Exams" icon="fas-house"
                                    :active="request()->routeIs('exams*')">
                                    @can('viewAny', \Modules\Exams\Models\Exam::class)
                                        <x-layouts.sidebar-two-level-link href="{{ route('exams.exams.index') }}" icon='fas-house'
                                            :active="request()->routeIs('exams.exams*')">Exams</x-layouts.sidebar-two-level-link>
                                    @endcan

                                    @can('viewAny', \Modules\Exams\Models\Grade::class)
                                        <x-layouts.sidebar-two-level-link href="{{ route('exams.grades.index') }}" icon='fas-house'
                                            :active="request()->routeIs('exams.grades*')">Grades</x-layouts.sidebar-two-level-link>
                                    @endcan
                                    
                                </x-layouts.sidebar-two-level-link-parent>

                            @endif

                            @if(
                                    Gate::check('viewAny', \Modules\Library\Models\Book::class) ||
                                    Gate::check('viewAny', \Modules\Library\Models\Loan::class)
                                )
                                <!-- Library-->

                                <x-layouts.sidebar-two-level-link-parent title="Library" icon="fas-house" :active="request()->routeIs('library*')">
                                    @can('viewAny', \Modules\Library\Models\Book::class)
                                        <x-layouts.sidebar-two-level-link href="{{ route('library.books.index') }}" icon='fas-house'
                                            :active="request()->routeIs('library.books*')">Books</x-layouts.sidebar-two-level-link>
                                    @endcan

                                    @can('viewAny', \Modules\Library\Models\Loan::class)
                                        <x-layouts.sidebar-two-level-link href="{{ route('library.loans.index') }}" icon='fas-house'
                                            :active="request()->routeIs('library.loans*')">Loans</x-layouts.sidebar-two-level-link>
                                    @endcan
                                    

                                </x-layouts.sidebar-two-level-link-parent>

                            @endif
                        </ul>
                    </nav>
                </div>
            </aside>
