import React, { useEffect, useState } from 'react';
import { Button, Popconfirm, Skeleton, message } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCartShopping, faCheck, faPalette, faSwatchbook } from '@fortawesome/free-solid-svg-icons';
import { __, sprintf } from '@wordpress/i18n';
import * as api from '../services/api';
import './setup-choices.css';

const SOURCES = {
  theme: __( 'Your theme’s page', 'shopglut' ),
  default: __( 'ShopGlut default page', 'shopglut' ),
  design: __( 'ShopGlut design', 'shopglut' ),
  template: __( 'ShopGlut builder layout', 'shopglut' ),
};

function Choice({ icon, title, current, children, action }) {
  return (
    <section className={'sg-setup-card' + (current ? ' is-current' : '')}>
      <h3><FontAwesomeIcon icon={icon} /> {title}</h3>
      {current ? <span className="sg-setup-current"><FontAwesomeIcon icon={faCheck} /> {__( 'Your choice', 'shopglut' )}</span> : null}
      <p>{children}</p>
      {action}
    </section>
  );
}

/**
 * The three ways the Woo pages can look. The themes themselves are listed under it by the Woo Themes screen.
 * `activeId` is the active Woo Theme: the status is read again when it changes.
 */
export default function SetupChoices({ activeId, onChanged, onBrowse }) {
  const [status, setStatus] = useState(null);
  const [error, setError] = useState('');
  const [busy, setBusy] = useState('');

  useEffect(() => {
    api.getSetup().then((s) => { setStatus(s); setError(''); }).catch((e) => setError(e.message));
  }, [activeId]);

  const choose = async (mode, done) => {
    setBusy(mode);
    try {
      setStatus(await api.chooseSetup(mode));
      message.success(done);
      onChanged();
    } catch (e) {
      message.error(e.message);
    } finally {
      setBusy('');
    }
  };

  if (error) return <p role="alert">{error}</p>;
  if (!status) return <Skeleton active paragraph={{ rows: 4 }} />;

  const { mode, theme, pages } = status;
  const onTheme = mode === 'theme';
  const leaves = onTheme ? sprintf( __( 'The Woo Theme “%s” is deactivated and your earlier WordPress theme comes back.', 'shopglut' ), theme.name ) : '';

  /** A choice button; leaving a Woo Theme changes the whole site, so it asks first. */
  const button = (value, label, done, primary, disabled) => {
    const props = { type: primary ? 'primary' : 'default', loading: busy === value, disabled: disabled || (!!busy && busy !== value) };
    return onTheme
      ? <Popconfirm title={leaves} onConfirm={() => choose(value, done)} okText={__( 'Continue', 'shopglut' )}><Button {...props}>{label}</Button></Popconfirm>
      : <Button {...props} onClick={() => choose(value, done)}>{label}</Button>;
  };

  return (
    <div className="sg-setup">
      <div className="sg-setup-cards">
        <Choice icon={faSwatchbook} title={__( 'A ShopGlut Woo Theme', 'shopglut' )} current={onTheme}
          action={<Button type={mode ? 'default' : 'primary'} onClick={onBrowse}>{__( 'See all themes', 'shopglut' )}</Button>}>
          {__( 'A complete store design: your WordPress theme changes, and all six Woo pages use the theme’s designs. Choose one from the list below.', 'shopglut' )}
        </Choice>
        <Choice icon={faCartShopping} title={__( 'ShopGlut default Woo pages', 'shopglut' )} current={mode === 'default'}
          action={button('default', mode === 'default' ? __( 'Set all pages to default again', 'shopglut' ) : __( 'Use default Woo pages', 'shopglut' ), __( 'ShopGlut default pages are in use.', 'shopglut' ), !mode)}>
          {onTheme
            ? __( 'Shop, product, cart, checkout, My Account and order pages that look like WooCommerce’s own, made by ShopGlut so you control every part and module.', 'shopglut' )
            : sprintf( __( 'Keep “%s” for your header, footer and other pages. Shop, product, cart, checkout, My Account and order pages look like WooCommerce’s own, made by ShopGlut so you control every part and module.', 'shopglut' ), theme.name )}
        </Choice>
        <Choice icon={faPalette} title={onTheme ? __( 'My earlier theme’s own pages', 'shopglut' ) : __( 'Keep my current theme’s pages', 'shopglut' )} current={mode === 'keep'}
          action={button('keep', onTheme ? __( 'Go back to my theme', 'shopglut' ) : __( 'Keep my theme’s pages', 'shopglut' ), __( 'Your theme draws the Woo pages. Modules work on them.', 'shopglut' ), false, mode === 'keep')}>
          {__( 'Your theme draws the Woo pages as before and the modules are added to them. Where a module appears depends on the theme, and some do not appear on block-based cart, checkout or product templates. All module places work on ShopGlut pages and Woo Themes.', 'shopglut' )}
        </Choice>
      </div>

      <table className="sg-setup-pages">
        <caption>{__( 'What your Woo pages use now', 'shopglut' )}</caption>
        <tbody>
          {pages.map((p) => (
            <tr key={p.kind}>
              <th scope="row">{p.label}</th>
              <td>{SOURCES[p.source]}{p.source === 'design' || p.source === 'template' ? ': ' + p.name : ''}</td>
              <td>
                {p.edit_url ? <a href={p.edit_url}>{__( 'Customize', 'shopglut' )}</a> : null}
                {p.view_url ? <a href={p.view_url} target="_blank" rel="noopener">{__( 'View', 'shopglut' )}</a> : null}
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
