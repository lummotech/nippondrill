import { initGlobalJpLoader } from './utils/jp-loader';

/**
 * Main entry point for Nihongo Drill.
 * Uses per-page dynamic imports so Vite automatically code-splits each module
 * and users only download the JavaScript needed for the page they visit.
 */
const pageModules = {
  home: () => import('./modules/home').then((m) => m.initHomePage()),
  'hiragana-katakana': () =>
    import('./modules/hiragana-katakana').then((m) => m.initHiraganaKatakanaPage()),
  'hiragana-katakana-mengingat': () =>
    import('./modules/hiragana-katakana-mengingat').then((m) => m.initMengingatPage()),
  'hiragana-katakana-baca-kata': () =>
    import('./modules/hiragana-katakana-baca-kata').then((m) => m.initBacaKataPage()),
  kanji: () => import('./modules/kanji').then((m) => m.initKanjiPage()),
  'kanji-hafalan': () =>
    import('./modules/kanji-hafalan').then((m) => m.initKanjiHafalanPage()),
  'kanji-menulis': () =>
    import('./modules/kanji-menulis').then((m) => m.initKanjiMenulisPage()),
  kotoba: () => import('./modules/kotoba').then((m) => m.initKotobaPage()),
  'kotoba-latihan': () =>
    import('./modules/kotoba-latihan').then((m) => m.initKotobaLatihanPage()),
  'kotoba-susun-kata': () =>
    import('./modules/kotoba-susun-kata').then((m) => m.initKotobaSusunKataPage()),
  'dev-login': () =>
    import('./modules/dev-login').then((m) => m.initDevLoginPage()),
  'admin-basic-words': () =>
    import('./modules/admin-basic-words').then((m) => m.initAdminBasicWordsPage()),
  'admin-kanji': () =>
    import('./modules/admin-kanji').then((m) => m.initAdminKanjiPage()),
  'admin-kotoba': () =>
    import('./modules/admin-kotoba').then((m) => m.initAdminKotobaPage()),
};

document.addEventListener('DOMContentLoaded', () => {
  initGlobalJpLoader();

  const page = document.body?.dataset?.page;
  if (page && pageModules[page]) {
    pageModules[page]();
  }
});
