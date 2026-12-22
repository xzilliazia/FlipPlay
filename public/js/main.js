import { setupHeroSlideshow } from './hero-slideshow.js';
import { setupKitsuGrids } from './kitsu-grids.js';
import { setupMobileMenu } from './mobile-menu.js';
import { setupNavigationAuth } from './nav-auth.js';
import { setupSearchBar } from './search-bar.js';
import { setupThemeToggle } from './theme.js';
import { setupVibeGrid } from './vibe-grid.js';

document.addEventListener('DOMContentLoaded', () => {
    setupMobileMenu();
    setupThemeToggle();
    setupSearchBar();
    setupNavigationAuth();
    setupHeroSlideshow();
    setupVibeGrid();
    setupKitsuGrids();
});
