// Category Color Function
function getCategoryClass(categoryName) {
    const categories = {
        'Electronics': 'category-electronics',
        'Fashion': 'category-fashion',
        'Home & Garden': 'category-home',
        'Books': 'category-books',
        'Sports': 'category-sports',
        'Health & Beauty': 'category-health',
        'Toys': 'category-toys',
        'Automotive': 'category-automotive'
    };
    return categories[categoryName] || 'category-other';
}

// UNIVERSAL DROPDOWN FIX - Works on ALL pages
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Applying universal dropdown fix...');
    
    // Get current page for logging
    const currentPath = window.location.pathname;
    console.log('Current page:', currentPath);
    
    // 1. FIX ALL DROPDOWN MENUS (Highest Priority)
    const dropdownMenus = document.querySelectorAll('.dropdown-menu');
    dropdownMenus.forEach((menu, index) => {
        // Set extremely high z-index
        menu.style.zIndex = '99999';
        menu.style.position = 'absolute';
        menu.style.boxShadow = '0 10px 30px rgba(0,0,0,0.3)';
        
        // Ensure parent has proper positioning
        const parent = menu.parentElement;
        if (parent) {
            parent.style.position = 'relative';
            parent.style.zIndex = '100000';
        }
        
        console.log(`Fixed dropdown #${index + 1}: z-index=99999`);
    });
    
    // 2. FIX NAVBAR (Below dropdowns but above content)
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        navbar.style.zIndex = '1000';
        navbar.style.position = 'relative';
        console.log('Fixed navbar: z-index=1000');
    }
    
    // 3. PUSH COMMON ELEMENTS TO BACKGROUND (Based on your previous fixes)
    const selectorsToLower = [
        // Cards and containers
        '.card:not(.dropdown-menu *)',
        '.alert:not(.dropdown-menu *)',
        '.table-responsive:not(.dropdown-menu *)',
        '.pagination:not(.dropdown-menu *)',
        
        // Your specific problematic elements
        '.logo-card',
        '.row.align-items-center.mb-5',
        '.card.text-center.slide-in',
        '.card.fade-in',
        '.card.shadow-lg:not(.dropdown-menu *)',
        '.card.shadow-sm:not(.dropdown-menu *)',
        '.card.border-0:not(.dropdown-menu *)',
        
        // Auth pages
        '.auth-card',
        '.auth-container',
        
        // Dashboard
        '.hover-lift',
        '.task-card'
    ];
    
    selectorsToLower.forEach(selector => {
        document.querySelectorAll(selector).forEach((el, idx) => {
            // Don't affect dropdown items
            if (!el.closest('.dropdown-menu')) {
                el.style.zIndex = '10';
                el.style.position = 'relative';
                if (idx === 0) console.log(`Lowered: ${selector} → z-index=10`);
            }
        });
    });
    
    // 4. PAGE-SPECIFIC ADJUSTMENTS (From your previous fixes)
    
    // Home page (/)
    if (currentPath === '/') {
        console.log('🏠 Applying home page specific fixes...');
        const logoCards = document.querySelectorAll('.logo-card');
        logoCards.forEach(card => {
            card.style.zIndex = '5';
            card.style.position = 'relative';
        });
        
        const logoRow = document.querySelector('.row.align-items-center.mb-5');
        if (logoRow) {
            logoRow.style.zIndex = '5';
            logoRow.style.position = 'relative';
        }
    }
    
    // Products pages (/products/*)
    if (currentPath.startsWith('/products')) {
        console.log('📦 Applying products page specific fixes...');
        
        // Push stats cards back
        const statsCards = document.querySelectorAll('.card.text-center');
        statsCards.forEach(card => {
            card.style.zIndex = '5';
            card.style.position = 'relative';
        });
        
        // Keep table functional
        const mainTableCard = document.querySelector('.card.fade-in');
        if (mainTableCard) {
            mainTableCard.style.zIndex = '15';
            mainTableCard.style.position = 'relative';
        }
        
        // Keep action buttons clickable
        const addProductBtn = document.querySelector('a[href*="/products/create"]');
        if (addProductBtn) {
            addProductBtn.style.zIndex = '20';
            addProductBtn.style.position = 'relative';
        }
    }
    
    // Show page (/products/{id})
    if (currentPath.match(/\/products\/\d+$/)) {
        console.log('👁️ Applying product show page specific fixes...');
        
        // Push all cards back except actions
        const cards = document.querySelectorAll('.card:not(.dropdown-menu *)');
        cards.forEach(card => {
            if (!card.closest('.dropdown-menu')) {
                card.style.zIndex = '5';
                card.style.position = 'relative';
            }
        });
        
        // But keep action card slightly higher
        const actionsCard = document.querySelector('.card.shadow-lg.mb-4.slide-in');
        if (actionsCard) {
            actionsCard.style.zIndex = '10';
            actionsCard.style.position = 'relative';
        }
    }
    
    // Dashboard page
    if (currentPath === '/dashboard') {
        console.log('📊 Applying dashboard page specific fixes...');
        
        // Push dashboard cards back
        const dashCards = document.querySelectorAll('.card.h-100:not(.dropdown-menu *)');
        dashCards.forEach(card => {
            card.style.zIndex = '5';
            card.style.position = 'relative';
        });
        
        // Keep quick action cards clickable
        const quickActions = document.querySelectorAll('.hover-lift');
        quickActions.forEach(card => {
            card.style.zIndex = '15';
            card.style.position = 'relative';
        });
    }
    
    // 5. EMERGENCY OVERRIDE: Force dropdowns on top with !important via style attribute
    setTimeout(() => {
        dropdownMenus.forEach(menu => {
            menu.setAttribute('style', 
                menu.getAttribute('style') + 
                ' z-index: 99999 !important;' +
                ' position: absolute !important;' +
                ' box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;'
            );
        });
    }, 100);
    
    console.log('✅ Universal dropdown fix applied successfully');
    console.log('📋 Hierarchy: Dropdowns(99999) > Navbar(1000) > Buttons(20) > Cards(5-15)');
});
