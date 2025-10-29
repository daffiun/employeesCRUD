<section class="bg-[#fafaf9] w-80 border-r border-gray-200 flex flex-col">
   {{-- Profile Section --}}
   <div class="flex p-4 items-center gap-3 border-b border-gray-200">
      <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white font-medium border-2 border-black">
         D
      </div>
      <span class="text-sm font-medium">Daffi</span>
   </div>

   {{-- Navigation --}}
   <nav class="p-4 space-y-1">
      <ul class="space-y-1">
         {{-- Dashboard --}}
         <li>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/home.svg') }}" alt="Dashboard" class="w-5 h-5 opacity-80">
               <span>Dashboard</span>
            </a>
         </li>

         {{-- Employees --}}
         <li>
            <a href="{{ route('employees.index') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/employees.svg') }}" alt="Employees" class="w-5 h-5 opacity-80">
               <span>Employees</span>
            </a>
         </li>

         {{-- Departments --}}
         <li>
            <a href="{{ route('departments.index') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/department.svg') }}" alt="Department" class="w-5 h-5 opacity-80">
               <span>Departments</span>
            </a>
         </li>

         {{-- Job Positions --}}
         <li>
            <a href="{{ route('positions.index') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/truck-regular-full.svg') }}" alt="Position" class="w-5 h-5 opacity-80">
               <span>Job Positions</span>
            </a>
         </li>

         {{-- Attendance --}}
         <li>
            <a href="{{ route('attendances.index') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/calendar-days-reg.svg') }}" alt="Attendance" class="w-5 h-5 opacity-80">
               <span>Attendance</span>
            </a>
         </li>

         {{-- Salary --}}
         <li>
            <a href="{{ route('salaries.index') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition">
               <img src="{{ asset('icons/money-bill-1-regular.svg') }}" alt="Salary" class="w-5 h-5 opacity-80">
               <span>Salaries</span>
            </a>
         </li>
      </ul>
   </nav>
</section>
