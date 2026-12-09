<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lending Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen font-sans antialiased">
    <!-- Top Teal Navbar -->
    <nav class="bg-[#19878e] px-12 py-4 flex justify-between items-center shadow-md">
        <a href="{{ route('loans.index') }}" class="text-white text-lg font-medium tracking-wide">
            Lending Demo
        </a>
        <div class="flex items-center space-x-6">
            <a href="{{ route('loans.index') }}" class="text-white hover:text-gray-200 font-medium">
                Loans
            </a>
            <a href="{{ route('debtors.index') }}" class="text-white hover:text-gray-200 font-medium">
                Debtor
            </a>
            <a href="{{ route('daily-collection.index') }}" class="text-white hover:text-gray-200 font-medium">
                Daily Collection
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto mt-10 px-6">
        @yield('content')
    </main>
</body>
</html>