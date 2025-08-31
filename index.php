<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>My Portfolio</title>
</head>
<body class="bg-gray-950 text-white font-poppins">

<?php

$name = "Nicole M. Berou";
$heroTitle = "Hi There! I'm <span class='text-pink-500'>Nicole</span>";
$heroSubtitle = "<span class='text-yellow-300 font-bold'>STI</span> STUDENT";
$heroDesc = "When I'm not coding, I love exploring new design trends, playing games, and engaging in creative projects! charett!!";
$aboutImg = "me.jpg";
$aboutDesc = "A Computer science student of STI Davao who has a goal to be a successful person in the future. I aim to be a frontend developer.";
$aboutInfo = [
    "Date of Birth" => "11 July 2003",
    "Nationality" => "Filipino",
    "Phone" => "09675222078",
    "Address" => "Davao City, Philippines",
    "Email" => "nicolemoralesberou35@email.com",
    "Spoken Languages" => "English - Tagalog"
];
$internshipImg = "RASI.png";
$internshipTitle = "RASI Computer, Inc.";
$internshipDesc = "In this event I've gained so much experience on the hardware side, sharpening my knowledge about tangible components. I've also gained knowledge on how the business operates and all that experience helped me shape who I am.";
$internshipDate = "April 18, to May 16, 2023";
$socials = [
    "Facebook" => [
        "url" => "https://www.facebook.com/nicole.moralesberou.7",
        "icon" => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.877v-6.987h-2.54v-2.89h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.632.771-1.632 1.562v1.875h2.773l-.443 2.89h-2.33v6.987C18.343 21.128 22 16.991 22 12"></path></svg>'
    ],
    "Instagram" => [
        "url" => "https://www.instagram.com/nicsxx_33/",
        "icon" => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm4.25 3.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5zm5.25.75a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"></path></svg>'
    ],
    "Github" => [
        "url" => "https://github.com/Keith3123",
        "icon" => '<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.484 2 12.021c0 4.426 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.009-.868-.014-1.703-2.782.605-3.369-1.342-3.369-1.342-.454-1.154-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.004.07 1.532 1.032 1.532 1.032.892 1.53 2.341 1.088 2.91.832.091-.647.35-1.088.636-1.339-2.221-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.025A9.564 9.564 0 0 1 12 6.844c.85.004 1.705.115 2.504.337 1.909-1.295 2.748-1.025 2.748-1.025.546 1.378.202 2.397.1 2.65.64.7 1.028 1.595 1.028 2.688 0 3.847-2.337 4.695-4.566 4.944.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.749 0 .268.18.58.688.482C19.138 20.197 22 16.444 22 12.021 22 6.484 17.523 2 12 2z"/></svg>'
    ]
];
$projects = [
    [
        "image" => "cbbc.png",
        "title" => "Empowering Pharmacies - Drug Inventory Management System",
        "subtitle" => "Programming 3 • 2nd Year, 1st Semester",
        "description" => "During this year (October 22 – December 18, 2024), my group and I developed Empowering Pharmacies, a modern inventory management system built in C# with Visual Studio 2022. The system was designed to help pharmacies efficiently manage their medication stocks by automating inventory tracking, expiration alerts, and replenishment monitoring. This project taught us how technology can solve real-world challenges in healthcare operations.",
        "role" => [
            "Developing the inventory tracking logic for medications and expiration dates.",
            "Assisting in database structuring and integration.",
            "Collaborating with teammates through project planning and version control."
        ]
    ],
    [
        "image" => "dsc.png",
        "title" => "Davao Sticker Custom",
        "subtitle" => "CS Elective 1 • 2nd Year, 2nd Semester",
        "description" => "During this year (April 30, 2025 - June 9, 2025), my group and I developed Davao Sticker Custom (DSC) was an online custom sticker ordering platform. The project aimed to provide customers with an easy way to design and order stickers online. The platform featured a user-friendly interface for designing stickers, a product catalog, and an order management system. This project helped us understand e-commerce development and user experience design.",
        "role" => [
            "Designed and managed the database using phpMyAdmin.",
            "Implemented backend functionality with Laravel (routes, controllers, and logic).",
            "Handled debugging and troubleshooting during development.",
            "Collaborated on GitHub by managing push and pull requests."
        ]
    ],
];
?>

<nav class="bg-black px-8 py-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-pink-500"><?php echo $name; ?></h2>
        <button id="menu-btn" class="md:hidden text-white focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <ul id="nav-links" class="hidden md:flex space-x-8">
            <li><a href="#hero" class="hover:text-pink-500">Home</a></li>
            <li><a href="#about" class="hover:text-pink-500">About</a></li>
            <li><a href="#internship" class="hover:text-pink-500">Internship</a></li>
            <li><a href="#projects" class="hover:text-pink-500">Project</a></li>
            <li><a href="#contacts" class="hover:text-pink-500">Contact</a></li>
        </ul>
    </div>
    <ul id="mobile-menu" class="md:hidden flex-col space-y-4 mt-4 hidden">
        <li><a href="#hero" class="block hover:text-pink-500">Home</a></li>
        <li><a href="#about" class="block hover:text-pink-500">About</a></li>
        <li><a href="#internship" class="block hover:text-pink-500">Internship</a></li>
        <li><a href="#projects" class="hover:text-pink-500">Project</a></li>
        <li><a href="#contacts" class="block hover:text-pink-500">Contact</a></li>
    </ul>
</nav>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>

<section id="hero" class="flex flex-col md:flex-row justify-between items-center px-8 py-20">
    <div class="max-w-xl">
        <h3 class="text-2xl mb-2 font-semibold"><?php echo $heroTitle; ?></h3>
        <h1 class="text-5xl font-bold mb-4"><?php echo $heroSubtitle; ?></h1>
        <p class="mb-6"><?php echo $heroDesc; ?></p>
        <a href="#contacts" class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded shadow">Contact Me</a>
    </div>
    <div class="mt-10 md:mt-0">
        <div class="w-72 h-72 rounded-full bg-gradient-to-br from-pink-500 via-orange-500 to-gray-900 flex items-center justify-center shadow-2xl animate-pulse"></div>
    </div>
</section>

<section id="about" class="py-20 px-8 bg-gray-950">
    <h2 class="text-3xl font-bold text-pink-500 uppercase text-center mb-10">About Me</h2>
    <div class="flex flex-col md:flex-row items-center justify-center gap-12">
        <img src="<?php echo $aboutImg; ?>" alt="Profile Picture" class="w-64 h-64 rounded-lg shadow-lg object-cover">
        <div class="max-w-lg">
            <h3 class="text-2xl font-bold mb-2"><?php echo $name; ?></h3>
            <p class="mb-4"><?php echo $aboutDesc; ?></p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <?php foreach ($aboutInfo as $label => $value): ?>
                    <p><strong><?php echo $label; ?>:</strong> <?php echo $value; ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section id="internship" class="py-20 px-8 bg-gray-950">
    <h2 class="text-3xl font-bold text-pink-500 uppercase text-center mb-10">Internship</h2>
    <div class="flex flex-col md:flex-row items-center justify-center gap-12">
        <img src="<?php echo $internshipImg; ?>" alt="Internship" class="w-64 h-64 rounded-lg shadow-lg object-cover  transform transition duration-300 ease-in-out hover:scale-105 hover:opacity-90">
        <div class="max-w-lg">
            <h3 class="text-2xl font-bold mb-2"><?php echo $internshipTitle; ?></h3>
            <p>
                <?php echo $internshipDesc; ?><br><br>
                <span class="text-sm text-gray-400"><?php echo $internshipDate; ?></span>
            </p>
        </div>
    </div>
</section>

<section id="projects" class="py-20 px-4 bg-gray-950">
    <h2 class="text-3xl font-bold text-pink-500 uppercase text-center mb-10">Projects</h2>
    <div class="flex flex-col items-center gap-8">
        <?php foreach ($projects as $project): ?>
            <div class="w-full bg-gray-900 text-white rounded-xl shadow overflow-hidden"> 
                <div class="flex flex-col md:flex-row">
                    <?php if (!empty($project['image'])): ?>
                        <img src="<?php echo $project['image']; ?>" alt="Project Image" class="w-full md:w-1/3 max-h-96 object-cover md:rounded-l-xl bg-black 
                        transform transition duration-300 ease-in-out hover:scale-105 hover:opacity-90">
                    <?php endif; ?>
                    <div class="flex-1 p-4"> 
                        <h3 class="text-2xl font-bold mb-1"><?php echo $project['title']; ?></h3>
                        <div class="text-sm font-semibold text-white mb-2"><?php echo $project['subtitle']; ?></div>
                        <p class="mb-3 leading-relaxed"><?php echo $project['description']; ?></p>
                        <ul class="list-disc list-inside text-sm text-white space-y-1">
                            <?php foreach ($project['role'] as $role): ?>
                                <li><?php echo $role; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer id="contacts" class="bg-black py-6 mt-12">
    <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-8">
        <p class="text-gray-400 text-sm mb-4 md:mb-0">&copy; <?php echo date('Y'); ?> <?php echo $name; ?>. All rights reserved.</p> 
        <div class="flex space-x-4">    
            <?php foreach ($socials as $platform => $data): ?>
                <a href="<?php echo $data['url']; ?>" target="_blank" aria-label="<?php echo $platform; ?>" class="hover:text-pink-500 transition">
                    <?php echo $data['icon']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</footer>    

</body>
</html>