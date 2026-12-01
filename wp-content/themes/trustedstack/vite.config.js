import { defineConfig } from 'vite';
import { transform as transformCSS } from 'lightningcss';
import { transform as minifyJS } from 'esbuild';
import { readFileSync, mkdirSync, writeFileSync } from 'fs';
import path from 'path';

const cssGroups = [
  {
    inputs: ['assets/css/header/header-about.css'],
    output: 'css/header/header-about.css',
  },
  {
    inputs: ['assets/css/footer/footer-about.css'],
    output: 'css/footer/footer-about.css',
  },
  {
    inputs: ['assets/css/base.css'],
    output: 'css/base.css',
  },
  {
    inputs: ['assets/css/header/header-common.css'],
    output: 'css/header/header-common.css',
  },
  {
    inputs: ['assets/css/footer/footer-common.css'],
    output: 'css/footer/footer-common.css',
  },
  {
    inputs: ['assets/css/supporting-members.css'],
    output: 'css/supporting-members.css',
  },
  {
    inputs: [
      'assets/css/home/home-critical.css',
      'assets/css/home/services.css',
      'assets/css/home/monetization.css',
    ],
    output: 'css/home/home-critical.css',
  },
  {
    inputs: [
      'assets/css/home/partners.css',
      'assets/css/home/provide.css',
      'assets/css/home/form.css',
    ],
    output: 'css/home/home.css',
  },
  {
    inputs: ['assets/css/wysiwyg-content.css'],
    output: 'css/wysiwyg-content.css',
  },
  {
    inputs: ['assets/css/thank-you/thank-you-critical.css'],
    output: 'css/thank-you/thank-you-critical.css',
  },
  {
    inputs: ['assets/css/form/form-critical.css'],
    output: 'css/form/form-critical.css',
  },
  {
    inputs: ['assets/css/generic/animation.css'],
    output: 'css/generic/animation.css',
  },
  {
    inputs: [
      'assets/css/homepage-by-shivam/tokens.css',
      'assets/css/homepage-by-shivam/banner.css',
    ],
    output: 'css/homepage-by-shivam/critical.css',
  },
  {
    inputs: [
      'assets/css/homepage-by-shivam/about.css',
      'assets/css/homepage-by-shivam/partners.css',
      'assets/css/homepage-by-shivam/testimonials.css',
      'assets/css/homepage-by-shivam/contact.css',
      'assets/css/homepage-by-shivam/footer.css',
    ],
    output: 'css/homepage-by-shivam/main.css',
  },
  {
    inputs: ['assets/css/about/about.css'],
    output: 'css/about/about.css',
  },
  {
    inputs: ['assets/css/careers/careers.css'],
    output: 'css/careers/careers.css',
  },
];

const jsGroups = [
  {
    inputs: ['assets/js/form.js'],
    output: 'js/form.js',
  },
  {
    inputs: ['assets/js/app.js'],
    output: 'js/app.js',
  },
  {
    inputs: ['assets/js/animation.js'],
    output: 'js/animation.js',
  },
  {
    inputs: ['assets/js/scroll-to-top.js'],
    output: 'js/scroll-to-top.js',
  },
  {
    inputs: ['assets/js/about.js'],
    output: 'js/about.js',
  },
  {
    inputs: ['assets/js/careers.js'],
    output: 'js/careers.js',
  },
];

function mixCompatPlugin() {
  let outDir = 'assets/dist';
  let shouldMinify = false;

  return {
    name: 'mix-compat',

    configResolved(config) {
      outDir = config.build.outDir;
      shouldMinify = config.build.minify !== false;
    },

    buildStart() {
      const root = process.cwd();
      for (const group of [...cssGroups, ...jsGroups]) {
        for (const file of group.inputs) {
          this.addWatchFile(path.resolve(root, file));
        }
      }
    },

    generateBundle(_options, bundle) {
      for (const key of Object.keys(bundle)) {
        delete bundle[key];
      }
    },

    async closeBundle() {
      const root = process.cwd();

      for (const { inputs, output } of cssGroups) {
        const combined = inputs
          .map((f) => readFileSync(path.join(root, f), 'utf-8'))
          .join('\n');

        let content = combined;

        if (shouldMinify) {
          const { code } = transformCSS({
            filename: output,
            code: Buffer.from(combined),
            minify: true,
            errorRecovery: true,
          });
          content = code.toString();
        }

        const dest = path.join(root, outDir, output);
        mkdirSync(path.dirname(dest), { recursive: true });
        writeFileSync(dest, content, 'utf-8');
        console.log(`  \x1b[32m✓\x1b[0m ${output}`);
      }

      for (const { inputs, output } of jsGroups) {
        const combined = inputs
          .map((f) => readFileSync(path.join(root, f), 'utf-8'))
          .join('\n');

        let content = combined;

        if (shouldMinify) {
          const result = await minifyJS(combined, { loader: 'js', minify: true });
          content = result.code;
        }

        const dest = path.join(root, outDir, output);
        mkdirSync(path.dirname(dest), { recursive: true });
        writeFileSync(dest, content, 'utf-8');
        console.log(`  \x1b[32m✓\x1b[0m ${output}`);
      }
    },
  };
}

export default defineConfig({
  build: {
    outDir: 'assets/dist',
    emptyOutDir: false,
    rollupOptions: {
      input: { _entry: '\0virtual:mix-compat' },
    },
  },
  plugins: [
    {
      name: 'mix-compat-virtual',
      resolveId(id) {
        if (id === '\0virtual:mix-compat') return id;
      },
      load(id) {
        if (id === '\0virtual:mix-compat') return '';
      },
    },
    mixCompatPlugin(),
  ],
});
