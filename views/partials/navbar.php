<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if (empty($baseUrl)) $baseUrl = '';
?>
  <nav class="bg-gray-800 px-4 py-3 flex items-center justify-between">
        <div class="flex items-center space-x-8">
            <!-- Logo -->
            <span class="text-indigo-400 text-2xl font-bold">~</span>
            <!-- Navigation Links -->
             <a href="<?php echo htmlspecialchars($baseUrl ? $baseUrl . '/' : '/'); ?>" class="<?php echo ($activePage == 'home') ? 'text-white font-semibold bg-gray-900 px-3 py-1 rounded' : 'text-gray-300 hover:text-white px-3 py-1'; ?>">Home</a>
                <a href="<?php echo htmlspecialchars($baseUrl . '/about'); ?>" class="<?php echo ($activePage == 'about') ? 'text-white font-semibold bg-gray-900 px-3 py-1 rounded' : 'text-gray-300 hover:text-white px-3 py-1'; ?>">About</a>
                <a href="<?php echo htmlspecialchars($baseUrl . '/contact'); ?>" class="<?php echo ($activePage == 'contact') ? 'text-white font-semibold bg-gray-900 px-3 py-1 rounded' : 'text-gray-300 hover:text-white px-3 py-1'; ?>">Contact</a>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Notification Icon -->
            <button class="text-gray-300 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 7.165 6 9.388 6 12v2.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </button>
            <!-- User Dropdown -->
            <div class="relative group">
                <button class="flex items-center focus:outline-none">
                    <img class="w-8 h-8 rounded-full border-2 border-white" src="https://randomuser.me/api/portraits/men/32.jpg" alt="User avatar">
                </button>
                
            </div>
        </div>
    </nav>