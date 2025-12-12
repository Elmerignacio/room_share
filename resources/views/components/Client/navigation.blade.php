<nav class="flex space-x-8">
    <a href="{{ route('client.account') }}" class="py-4 px-1 {{ request()->routeIs('client.account') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
      Profile
    </a>
    <a href="{{ route('client.applications') }}" class="py-4 px-1 {{ request()->routeIs('client.applications') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none relative">
      My Applications
      @if(isset($pendingApplicationsCount) && $pendingApplicationsCount > 0)
        <span class="absolute top-3 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
      @endif
    </a>
    <a href="{{ route('client.rental') }}" class="py-4 px-1 {{ request()->routeIs('client.rental') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
      My Rentals
    </a>
     <a href="{{ route('client.visit.requests') }}" class="py-4 px-1 {{ request()->routeIs('client.visit.requests') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
      My Visit Requests
    </a>
    <a href="{{ route('client.report.problem') }}" class="py-4 px-1 {{ request()->routeIs('client.report.problem') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none">
      Report a Problem
    </a>
    <a href="{{ route('client.inquiry') }}" class="py-4 px-1 {{ request()->routeIs('client.inquiry') ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }} font-medium text-sm focus:outline-none relative">
      Inquiries
      @if(isset($clientUnreadInquiriesCount) && $clientUnreadInquiriesCount > 0)
        <span class="absolute top-3 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
      @endif
    </a>
</nav>