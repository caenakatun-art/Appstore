<?php

require_once 'config.php';

$settings = getSettings($conn);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $settings['site_name']; ?></title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        .scrollbar-hide {

            -ms-overflow-style: none;

            scrollbar-width: none;

        }

        .scrollbar-hide::-webkit-scrollbar {

            display: none;

        }

        .app-card {

            transition: all 0.3s ease;

        }

        .app-card:hover {

            transform: translateY(-4px);

        }

    </style>

</head>

<body class="bg-gray-50">

    <!-- Header -->

    <header class="bg-white shadow-sm sticky top-0 z-10">

        <div class="container mx-auto px-4 py-3 flex justify-between items-center">

            <h1 class="text-xl font-bold text-purple-600"><?php echo $settings['site_name']; ?></h1>

            

            <!-- Search Bar -->

            <div class="relative flex-1 mx-4 max-w-md">

                <input type="text" id="searchInput" placeholder="Search apps..." 

                    class="w-full py-2 px-4 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-gray-100">

                <button id="searchBtn" class="absolute right-3 top-2 text-gray-500">

                    <i class="fas fa-search"></i>

                </button>

            </div>

            

            <!-- User Menu -->

            <div class="flex items-center space-x-4">

                <?php if (isLoggedIn()): ?>

                    <a href="profile.php" class="text-gray-700 hover:text-purple-600">

                        <i class="fas fa-user"></i>

                    </a>

                    <a href="logout.php" class="text-gray-700 hover:text-purple-600">

                        <i class="fas fa-sign-out-alt"></i>

                    </a>

                <?php else: ?>

                    <a href="login.php" class="text-gray-700 hover:text-purple-600 text-sm">Login</a>

                <?php endif; ?>

            </div>

        </div>

    </header>

    <main class="container mx-auto px-4 py-4">

        <!-- App of the Week - Only show if featured app exists -->

        <?php

        $featured_app_id = $settings['featured_app_id'] ?? null;

        if ($featured_app_id) {

            $stmt = $conn->prepare("SELECT * FROM apps WHERE id = ? AND status = 'approved'");

            $stmt->bind_param("i", $featured_app_id);

            $stmt->execute();

            $featured_app = $stmt->get_result()->fetch_assoc();

            

            if ($featured_app) {

                $publisher = getUserInfo($conn, $featured_app['publisher_id']);

                echo '

                <section class="mb-8">

                    <h2 class="text-xl font-bold mb-4 text-gray-800">App of the Week</h2>

                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl p-6 text-white shadow-lg">

                        <div class="flex flex-col md:flex-row items-center">

                            <img src="assets/uploads/icons/' . $featured_app['icon'] . '" 

                                 alt="' . $featured_app['title'] . '" 

                                 class="w-24 h-24 rounded-2xl mb-4 md:mb-0 md:mr-6 shadow-md">

                            <div class="flex-1">

                                <h3 class="text-2xl font-bold">' . $featured_app['title'] . '</h3>

                                <p class="my-2 opacity-90">' . substr($featured_app['description'], 0, 150) . '...</p>

                                <div class="flex items-center mt-4">

                                    <a href="app.php?id=' . $featured_app['id'] . '" 

                                       class="bg-white text-purple-600 px-6 py-2 rounded-full font-semibold hover:bg-gray-100 transition shadow-md">

                                       Explore App

                                    </a>

                                    <span class="ml-4 opacity-90">' . $featured_app['downloads'] . ' downloads</span>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>';

            }

        }

        ?>

        <!-- Trending Apps - Horizontal Scrollable -->

        <section class="mb-8">

            <div class="flex justify-between items-center mb-4">

                <h2 class="text-xl font-bold text-gray-800">Trending Apps</h2>

                <a href="category.php?sort=popular" class="text-purple-600 text-sm font-medium hover:underline">View All</a>

            </div>

            <div class="relative">

                <div class="flex overflow-x-auto scrollbar-hide space-x-4 pb-4 -mx-2 px-2">

                    <?php

                    $result = $conn->query("SELECT * FROM apps WHERE status = 'approved' ORDER BY downloads DESC LIMIT 10");

                    if ($result->num_rows > 0) {

                        while ($app = $result->fetch_assoc()) {

                            echo '

                            <a href="app.php?id=' . $app['id'] . '" class="flex-shrink-0 w-28 app-card">

                                <div class="bg-white rounded-2xl shadow-sm p-3 text-center hover:shadow-md transition">

                                    <img src="assets/uploads/icons/' . $app['icon'] . '" 

                                         alt="' . $app['title'] . '" 

                                         class="w-16 h-16 rounded-xl mx-auto mb-2 object-cover">

                                    <h3 class="font-medium text-sm text-gray-800 truncate">' . $app['title'] . '</h3>

                                </div>

                            </a>';

                        }

                    } else {

                        echo '<p class="text-gray-500 text-center py-4 w-full">No trending apps available.</p>';

                    }

                    ?>

                </div>

                

                <!-- Scroll indicators -->

                <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-gray-50 to-transparent pointer-events-none"></div>

                <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-gray-50 to-transparent pointer-events-none"></div>

            </div>

        </section>

        <!-- Newly Added Apps - Horizontal Scrollable -->

        <section class="mb-8">

            <div class="flex justify-between items-center mb-4">

                <h2 class="text-xl font-bold text-gray-800">Newly Added</h2>

                <a href="category.php?sort=new" class="text-purple-600 text-sm font-medium hover:underline">View All</a>

            </div>

            <div class="relative">

                <div class="flex overflow-x-auto scrollbar-hide space-x-4 pb-4 -mx-2 px-2">

                    <?php

                    $result = $conn->query("SELECT * FROM apps WHERE status = 'approved' ORDER BY created_at DESC LIMIT 10");

                    if ($result->num_rows > 0) {

                        while ($app = $result->fetch_assoc()) {

                            echo '

                            <a href="app.php?id=' . $app['id'] . '" class="flex-shrink-0 w-28 app-card">

                                <div class="bg-white rounded-2xl shadow-sm p-3 text-center hover:shadow-md transition">

                                    <img src="assets/uploads/icons/' . $app['icon'] . '" 

                                         alt="' . $app['title'] . '" 

                                         class="w-16 h-16 rounded-xl mx-auto mb-2 object-cover">

                                    <h3 class="font-medium text-sm text-gray-800 truncate">' . $app['title'] . '</h3>

                                </div>

                            </a>';

                        }

                    } else {

                        echo '<p class="text-gray-500 text-center py-4 w-full">No new apps available.</p>';

                    }

                    ?>

                </div>

                

                <!-- Scroll indicators -->

                <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-gray-50 to-transparent pointer-events-none"></div>

                <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-gray-50 to-transparent pointer-events-none"></div>

            </div>

        </section>

        <!-- Categories Section -->

        <section class="mb-8">

            <div class="flex justify-between items-center mb-4">

                <h2 class="text-xl font-bold text-gray-800">Categories</h2>

                <a href="category.php" class="text-purple-600 text-sm font-medium hover:underline">View All</a>

            </div>

            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">

                <?php

                $categories = $conn->query("SELECT * FROM categories ORDER BY name LIMIT 12");

                $category_icons = [

                    'Games' => 'gamepad',

                    'Productivity' => 'briefcase',

                    'Education' => 'graduation-cap',

                    'Entertainment' => 'film',

                    'Social' => 'users',

                    'Utilities' => 'tools',

                    'Music' => 'music',

                    'Photo' => 'camera',

                    'Health' => 'heartbeat',

                    'Shopping' => 'shopping-bag',

                    'Finance' => 'chart-line',

                    'Travel' => 'map-marked-alt'

                ];

                

                while ($category = $categories->fetch_assoc()) {

                    $icon = $category_icons[$category['name']] ?? 'mobile-alt';

                    echo '

                    <a href="category.php?category=' . $category['id'] . '" class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md transition">

                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 mx-auto mb-2">

                            <i class="fas fa-' . $icon . '"></i>

                        </div>

                        <span class="text-xs font-medium text-gray-700">' . $category['name'] . '</span>

                    </a>';

                }

                ?>

            </div>

        </section>

        <!-- Top Apps by Category - Vertical List -->

        <section class="mb-12">

            <h2 class="text-xl font-bold mb-4 text-gray-800">Top Apps</h2>

            <div class="space-y-4">

                <?php

                // Get top 3 categories with most apps

                $top_categories = $conn->query("

                    SELECT c.id, c.name, COUNT(a.id) as app_count 

                    FROM categories c 

                    LEFT JOIN apps a ON c.id = a.category AND a.status = 'approved' 

                    GROUP BY c.id 

                    ORDER BY app_count DESC 

                    LIMIT 3

                ");

                

                while ($category = $top_categories->fetch_assoc()) {

                    echo '<div class="bg-white rounded-2xl shadow-sm overflow-hidden">';

                    echo '<div class="p-4 border-b border-gray-100">';

                    echo '<h3 class="font-bold text-lg text-gray-800">' . $category['name'] . '</h3>';

                    echo '</div>';

                    

                    echo '<div class="p-4">';

                    // Get top 4 apps from this category

                    $apps = $conn->query("

                        SELECT * FROM apps 

                        WHERE category = " . $category['id'] . " AND status = 'approved' 

                        ORDER BY downloads DESC 

                        LIMIT 4

                    ");

                    

                    if ($apps->num_rows > 0) {

                        echo '<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">';

                        while ($app = $apps->fetch_assoc()) {

                            echo '

                            <a href="app.php?id=' . $app['id'] . '" class="group">

                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition">

                                    <img src="assets/uploads/icons/' . $app['icon'] . '" 

                                         alt="' . $app['title'] . '" 

                                         class="w-12 h-12 rounded-xl object-cover flex-shrink-0">

                                    <div class="flex-1 min-w-0">

                                        <h4 class="font-medium text-gray-800 text-sm group-hover:text-purple-600 truncate">' . $app['title'] . '</h4>

                                        <p class="text-xs text-gray-500">' . $app['downloads'] . ' downloads</p>

                                    </div>

                                </div>

                            </a>';

                        }

                        echo '</div>';

                        

                        // View more button

                        echo '<div class="mt-4 text-center">';

                        echo '<a href="category.php?category=' . $category['id'] . '" class="text-purple-600 text-sm font-medium hover:underline">View More ' . $category['name'] . ' Apps</a>';

                        echo '</div>';

                    } else {

                        echo '<p class="text-gray-500 text-center py-4">No apps in this category yet.</p>';

                    }

                    

                    echo '</div>';

                    echo '</div>';

                }

                ?>

            </div>

        </section>

    </main>

    <!-- Fixed Bottom Navigation -->

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 py-2 px-6 flex justify-around shadow-lg">

        <a href="index.php" class="flex flex-col items-center text-purple-600">

            <i class="fas fa-home text-lg"></i>

            <span class="text-xs mt-1">Home</span>

        </a>

        <a href="category.php" class="flex flex-col items-center text-gray-600">

            <i class="fas fa-th-large text-lg"></i>

            <span class="text-xs mt-1">Categories</span>

        </a>

        <a href="profile.php" class="flex flex-col items-center text-gray-600">

            <i class="fas fa-user text-lg"></i>

            <span class="text-xs mt-1">Profile</span>

        </a>

    </nav>

    <script>

        // Search functionality

        document.getElementById('searchBtn').addEventListener('click', function() {

            const searchTerm = document.getElementById('searchInput').value;

            if (searchTerm.trim()) {

                window.location.href = 'category.php?search=' + encodeURIComponent(searchTerm);

            }

        });

        document.getElementById('searchInput').addEventListener('keypress', function(e) {

            if (e.key === 'Enter') {

                document.getElementById('searchBtn').click();

            }

        });

        // Add horizontal scroll with mouse drag

        document.addEventListener('DOMContentLoaded', function() {

            const scrollContainers = document.querySelectorAll('.flex.overflow-x-auto');

            

            scrollContainers.forEach(container => {

                let isDown = false;

                let startX;

                let scrollLeft;

                container.addEventListener('mousedown', (e) => {

                    isDown = true;

                    container.classList.add('active');

                    startX = e.pageX - container.offsetLeft;

                    scrollLeft = container.scrollLeft;

                });

                container.addEventListener('mouseleave', () => {

                    isDown = false;

                    container.classList.remove('active');

                });

                container.addEventListener('mouseup', () => {

                    isDown = false;

                    container.classList.remove('active');

                });

                container.addEventListener('mousemove', (e) => {

                    if (!isDown) return;

                    e.preventDefault();

                    const x = e.pageX - container.offsetLeft;

                    const walk = (x - startX) * 2;

                    container.scrollLeft = scrollLeft - walk;

                });

            });

        });

    </script>

</body>

</html>
