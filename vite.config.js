import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'path';
import { createRequire } from 'module';

const require = createRequire(import.meta.url);

/* React comes from WordPress (script handles "react" and "react-dom"), never from the bundle. */
function wordpressReact() {
  const globals = { react: 'React', 'react-dom': 'ReactDOM', 'react-dom/client': 'ReactDOM' };
  const exportsOf = (name) => Object.keys(require(name)).filter((k) => k !== 'default' && /^[A-Za-z_]\w*$/.test(k));
  /* WordPress 6.2 has no "react-jsx-runtime" script, so the two JSX calls are made from React itself. */
  const jsx = `const R = window.React;
export const Fragment = R.Fragment;
export function jsx(type, props, key) { return R.createElement(type, key === undefined ? props : { ...props, key }); }
export const jsxs = jsx;
export function jsxDEV(type, props, key) { return jsx(type, props, key); }`;
  return {
    name: 'wordpress-react',
    enforce: 'pre',
    resolveId(id) {
      if (globals[id] || id === 'react/jsx-runtime' || id === 'react/jsx-dev-runtime') return `\0wp:${id}`;
      return null;
    },
    load(id) {
      if (!id.startsWith('\0wp:')) return null;
      const name = id.slice(4);
      if (!globals[name]) return jsx;
      return `const m = window.${globals[name]};\nexport default m;\n` + exportsOf(name).map((k) => `export const ${k} = m.${k};`).join('\n');
    },
  };
}

const page = (name) => resolve(__dirname, `assets/src/pages/index-${name}.jsx`);

export default defineConfig({
  plugins: [wordpressReact(), react()],
  // Relative URLs: assets are served from the plugin folder, not the site root.
  base: './',
  build: {
    outDir: 'resources',
    emptyOutDir: true,
    // PHP reads .vite/manifest.json to load only the CSS of the current page's entry.
    manifest: true,
    rollupOptions: {
      input: {
        dashboard: page('dashboard'),
        modules: page('modules'),
        layouts: page('layouts'),
        panel: page('panel'),
        tools: page('tools'),
        templates: page('templates'),
        app: page('app'),
      },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: 'chunks/[name]-[hash].js',
        // Split the big libraries from our own code: the browser caches them across plugin updates.
        manualChunks(id) {
          if (!id.includes('node_modules')) return undefined;
          if (/node_modules\/(@fortawesome)\//.test(id)) return 'vendor-fontawesome';
          if (/node_modules\/(antd|@ant-design|rc-[^/]+|@rc-component|@ctrl|dayjs|@emotion|stylis)\//.test(id)) return 'vendor-antd';
          return undefined;
        },
        assetFileNames: 'assets/[name][extname]',
      },
    },
    sourcemap: false,
    minify: 'esbuild',
  },
  server: { hmr: false },
});
