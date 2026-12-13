import React, { useEffect, useState } from 'react';
import { Button, Segmented, Skeleton, message } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faStar, faCheck, faWandMagicSparkles, faSliders, faEnvelope, faEye, faChartLine } from '@fortawesome/free-solid-svg-icons';
import { __, _n, sprintf } from '@wordpress/i18n';
import Header from '../components/Header';
import DesignGrid from '../components/DesignGrid';
import { _admin, _modules, _pg } from '../components/adminData';
import { moduleIcon } from '../components/icons';
import * as api from '../services/api';
import { applyFilters } from '../extend';

const UP_ICONS = [faWandMagicSparkles, faSliders, faEnvelope, faEye, faChartLine];

/** Every Pro template, one builder or module at a time. */
function ProTemplates({ only = '' }) {
  const [data, setData] = useState(null);
  const [module, setModule] = useState(only);
  const [error, setError] = useState('');

  useEffect(() => {
    let live = true;
    setError('');
    api.getProTemplates(module).then((d) => { if (live) setData(d); }).catch((e) => { if (live) setError(e.message); });
    return () => { live = false; };
  }, [module]);

  // A module without Pro templates (Wishlist) shows no template section.
  if (only && (error || (data && !data.groups.some((g) => g.id === only && g.count)))) return null;
  if (error) return <p role="alert">{error}</p>;
  if (!data) return <Skeleton active paragraph={{ rows: 8 }} />;

  const total = data.groups.reduce((n, g) => n + (!only || g.id === only ? g.count : 0), 0);
  const loading = !!module && module !== data.module;

  return (
    <section className="sg-designs">
      <div className="sg-designs-head">
        <div>
          <h2>{sprintf( __( 'Pro templates (%d)', 'shopglut' ), total )}</h2>
          <p className="sg-muted">{__( 'Press Preview on a template to see it in full. Page previews load from appglut.com.', 'shopglut' )}</p>
        </div>
      </div>
      {only ? null : (
        <div className="sg-pro-groups">
          <Segmented value={module || data.module} onChange={setModule} options={data.groups.map((g) => ({ value: g.id, label: `${g.title} (${g.count})` }))} />
        </div>
      )}
      {loading ? <Skeleton active paragraph={{ rows: 8 }} /> : (
        <DesignGrid key={data.module} cards={data.cards} actions={(d) => (d.locked ? <Button size="small" href={_admin.pro_url} target="_blank" rel="noopener">{__( 'Get ShopGlut Pro', 'shopglut' )}</Button> : null)} />
      )}
    </section>
  );
}

/** Every module with Pro features, as tiles that open its Pro page. */
const proCount = (m) => (m.pro_details.length ? m.pro_details.reduce((n, g) => n + g.items.length, 0) : (m.pro_features.length || m.features.length));

// Builders are sold on their page designs, so they show the number of Pro templates.
function useProTemplateCounts() {
  const [counts, setCounts] = useState({});
  useEffect(() => {
    api.getProTemplates('').then((d) => setCounts(Object.fromEntries(d.groups.map((g) => [g.id, g.count])))).catch(() => {});
  }, []);
  return counts;
}

const templatesLabel = (n) => sprintf( _n( '%d Pro template', '%d Pro templates', n, 'shopglut' ), n );

function ProModuleGrid({ modules, current = '' }) {
  const base = _pg.pro_page;
  const templates = useProTemplateCounts();
  return (
    <nav className="sg-up-modules" aria-label={__( 'Pro features by module', 'shopglut' )}>
      {/* Disabled modules are left out. */}
      {modules.filter((m) => !m.blocked && (m.pro_features.length || m.pro)).map((m) => (
        <a key={m.id} href={base + '&module=' + m.id} className={m.id === current ? 'is-current' : ''} aria-current={m.id === current ? 'page' : undefined}>
          <span className="sg-up-mod-icon"><FontAwesomeIcon icon={moduleIcon(m.icon)} /></span>
          <span className="sg-up-mod-name">{m.title}</span>
          <span className="sg-up-mod-count">{m.category === 'builders' && templates[m.id] ? templatesLabel(templates[m.id]) : m.pro ? __( 'Pro module', 'shopglut' ) : sprintf( _n( '%d Pro feature', '%d Pro features', proCount(m), 'shopglut' ), proCount(m) )}</span>
        </a>
      ))}
    </nav>
  );
}

/** What ShopGlut Pro adds to one module (?module=), with that module's Pro templates. */
function ModuleProPage({ id }) {
  const [modules, setModules] = useState(null);
  useEffect(() => {
    api.getModules().then((d) => setModules(d.modules)).catch((e) => message.error(e.message));
  }, [id]);
  const module = (modules || []).find((m) => m.id === id) || null;

  const info = _modules[id];
  const groups = module && module.pro_details.length ? module.pro_details : [{ title: __( 'Pro features', 'shopglut' ), items: module ? (module.pro_features.length ? module.pro_features : module.features) : [] }];
  const total = groups.reduce((n, g) => n + g.items.length, 0);
  // A Pro-only module has nothing in the free plugin.
  const free = module && !module.pro ? module.features : [];
  const templates = useProTemplateCounts();
  const designs = module && module.category === 'builders' ? templates[id] || 0 : 0;
  const buy = _admin.pro_enabled ? null : (
    <Button type="primary" size="large" className="sg-up-buy" href={_admin.pro_url} target="_blank" rel="noopener" icon={<FontAwesomeIcon icon={faStar} />}>{__( 'Get ShopGlut Pro', 'shopglut' )}</Button>
  );

  return (
    <div className="sg-page">
      <Header />
      <div className="sg-body sg-up">
        <section className="sg-up-hero">
          <span className="sg-up-badge"><FontAwesomeIcon icon={faStar} /> {__( 'ShopGlut Pro', 'shopglut' )}</span>
          <h1>{sprintf( __( 'Get more from %s', 'shopglut' ), info.title )}</h1>
          <p>{!module ? '' : designs
            ? sprintf( __( '%s and more features, added on top of the free plugin. Your settings and data stay as they are.', 'shopglut' ), templatesLabel(designs) )
            : sprintf( __( '%d extra features, added on top of the free plugin. Your settings and data stay as they are.', 'shopglut' ), total )}</p>
          <div className="sg-up-actions">
            {buy}
            {info.enabled ? <Button size="large" ghost href={info.url}>{sprintf( __( 'Back to %s', 'shopglut' ), info.title )}</Button> : null}
            {_pg.pro ? <Button size="large" type="link" href={_pg.pro}>{__( 'All Pro features', 'shopglut' )}</Button> : null}
          </div>
        </section>

        {modules ? <ProModuleGrid modules={modules} current={id} /> : null}

        {!module ? <Skeleton active /> : (
          <>
            <h2 className="sg-up-title">{__( 'What you unlock', 'shopglut' )}</h2>
            <div className="sg-up-grid">
              {groups.map((g, i) => (
                <article key={g.title} className={'sg-up-card sg-up-tone' + (i % 5)}>
                  <span className="sg-up-icon"><FontAwesomeIcon icon={UP_ICONS[i % UP_ICONS.length]} /></span>
                  <h3>{g.title}</h3>
                  {g.text ? <p>{g.text}</p> : null}
                  <ul>{g.items.map((x) => <li key={x}><FontAwesomeIcon icon={faCheck} />{x}</li>)}</ul>
                </article>
              ))}
            </div>

            <h2 className="sg-up-title">{__( 'Free and Pro compared', 'shopglut' )}</h2>
            <table className="sg-up-table">
              <thead><tr><th>{__( 'Feature', 'shopglut' )}</th><th>{__( 'Free', 'shopglut' )}</th><th className="is-pro">{__( 'Pro', 'shopglut' )}</th></tr></thead>
              <tbody>
                {free.map((x) => <tr key={x}><td>{x}</td><td><FontAwesomeIcon icon={faCheck} aria-label={__( 'Included', 'shopglut' )} /></td><td className="is-pro"><FontAwesomeIcon icon={faCheck} aria-label={__( 'Included', 'shopglut' )} /></td></tr>)}
                {groups.flatMap((g) => g.items).map((x) => <tr key={x}><td>{x}</td><td className="is-no">—</td><td className="is-pro"><FontAwesomeIcon icon={faCheck} aria-label={__( 'Included', 'shopglut' )} /></td></tr>)}
              </tbody>
            </table>
          </>
        )}
        <div style={{ marginTop: 28 }}><ProTemplates only={id} /></div>

        {buy ? (
          <section className="sg-up-final">
            <div>
              <h2>{sprintf( __( 'Ready to upgrade %s?', 'shopglut' ), info.title )}</h2>
              <p>{__( 'Install ShopGlut Pro next to the free plugin. There is nothing to migrate.', 'shopglut' )}</p>
            </div>
            {buy}
          </section>
        ) : null}
      </div>
    </div>
  );
}

/** What ShopGlut Pro adds, module by module (from each module's pro_features). */
function ProPage() {
  const [modules, setModules] = useState(null);
  useEffect(() => {
    api.getModules().then((d) => setModules(d.modules)).catch((e) => message.error(e.message));
  }, []);

  return (
    <div className="sg-page">
      <Header />
      <div className="sg-body">
        <section className="sg-hero sg-hero-pro">
          <div>
            <h1 className="sg-hero-title"><FontAwesomeIcon icon={faStar} /> {__( 'ShopGlut Pro', 'shopglut' )}</h1>
            <p className="sg-hero-text">{__( 'More templates for every builder, Pro-only modules and advanced features — added on top of the free plugin, nothing to migrate.', 'shopglut' )}</p>
            <div className="sg-hero-actions">
              <Button type="primary" size="large" href={_admin.pro_url} target="_blank">{__( 'Get ShopGlut Pro', 'shopglut' )}</Button>
            </div>
          </div>
        </section>
        <h2 className="sg-up-title">{__( 'Pro features by module', 'shopglut' )}</h2>
        {!modules ? <Skeleton active /> : <ProModuleGrid modules={modules} />}
        <div style={{ marginTop: 32 }}><ProTemplates /></div>
      </div>
    </div>
  );
}

/**
 * Page shell for the Pro features page and add-on pages. The page slug picks the component an add-on
 * registered with the `shopglut.adminPages` filter: { 'shopglut-reports': { component } }.
 */
export default function AddonPage() {
  const slug = _admin.page || '';
  if (slug === 'shopglut-pro') {
    const id = new URLSearchParams(window.location.search).get('module') || '';
    return _modules[id] ? <ModuleProPage id={id} /> : <ProPage />;
  }

  const page = applyFilters('shopglut.adminPages', {})[slug];
  if (!page || !page.component) {
    return (
      <div className="sg-page">
        <Header />
        <div className="sg-body" style={{ paddingTop: 60, textAlign: 'center' }}>
          {__( 'This page belongs to an add-on that is not active.', 'shopglut' )}
        </div>
      </div>
    );
  }
  const Page = page.component;
  return <Page slug={slug} Header={Header} />;
}
