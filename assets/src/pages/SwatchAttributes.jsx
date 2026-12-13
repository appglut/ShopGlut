import React, { useCallback, useEffect, useRef, useState } from 'react';
import { Button, Checkbox, Empty, Form, Input, Modal, Popconfirm, Segmented, Select, Spin, Table, Tag, message } from 'antd';
import { AppstoreOutlined, BgColorsOutlined, DeleteOutlined, EditOutlined, PlusOutlined, UndoOutlined, UnorderedListOutlined } from '@ant-design/icons';
import { __, sprintf } from '@wordpress/i18n';
import Header from '../components/Header';
import DesignGrid from '../components/DesignGrid';
import ModuleHeader from '../components/ModuleHeader';
import { _admin, _pg } from '../components/adminData';
import * as api from '../services/api';
import './swatch-attributes.css';

const call = (action, data, method = 'POST') => api.request('shopglut_swatch_' + action, data, method);

/** A swatch group drawn by PHP, kept apart from the admin's styles in a shadow root. */
export function SwatchPreview({ preview, styles }) {
  const host = useRef(null);

  useEffect(() => {
    if (!host.current || !preview) return undefined;
    const root = host.current.shadowRoot || host.current.attachShadow({ mode: 'open' });
    root.innerHTML = '';
    [...styles, ...preview.styles].forEach((url) => {
      const link = document.createElement('link');
      link.rel = 'stylesheet';
      link.href = url;
      root.appendChild(link);
    });
    const css = document.createElement('style');
    css.textContent = preview.css;
    const body = document.createElement('div');
    body.style.padding = '30px 10px 22px';
    // Markup built and escaped by the swatch renderer on the server.
    body.innerHTML = preview.html;
    root.append(css, body);

    const pick = (e) => {
      const item = e.target.closest('.sgs-item');
      if (!item) return;
      const group = item.closest('.sgs');
      group.querySelectorAll('.sgs-item').forEach((other) => other.classList.toggle('is-on', other === item));
      const value = group.querySelector('.sgs-chosen-value');
      if (value) value.textContent = item.getAttribute('data-name');
    };
    root.addEventListener('click', pick);
    return () => root.removeEventListener('click', pick);
  }, [preview, styles]);

  return <div ref={host} className="sg-attr-preview" />;
}

/** The templates of the Templates page, with a button to use one for this attribute. */
function TemplatePicker({ attribute, onApply, onClose }) {
  const [templates, setTemplates] = useState(null);
  const [live, setLive] = useState(null);
  const [tier, setTier] = useState('free');
  const [busy, setBusy] = useState('');

  useEffect(() => {
    setTemplates(null);
    setBusy('');
    if (!attribute) return;
    call('attribute_templates', { attribute: attribute.taxonomy }, 'GET')
      .then((d) => setTemplates(d.templates))
      .catch((e) => { message.error(e.message); onClose(); });
    call('template_previews', {}, 'GET').then(setLive).catch(() => setLive({ previews: {}, styles: [] }));
  }, [attribute]);

  const cards = (templates || []).map((t) => ({
    ...t,
    in_use: !!attribute && attribute.source === 'own' && attribute.template === t.id,
  }));
  const shown = cards.filter((t) => (tier === 'pro' ? t.pro : !t.pro));
  const thumb = live ? (d) => (live.previews[d.id] ? <SwatchPreview preview={live.previews[d.id]} styles={live.styles} /> : null) : null;

  return (
    <Modal open={!!attribute} onCancel={onClose} footer={null} width={1180} title={attribute ? sprintf( __( 'Choose a template for “%s”', 'shopglut' ), attribute.label ) : ''}>
      {/* The attribute is cleared while the window closes. */}
      {!templates || !attribute ? <div className="sg-attr-loading"><Spin /></div> : (
        <section className="sg-designs">
          <div className="sg-designs-head">
            <Segmented value={tier} onChange={setTier} options={[
              { label: sprintf( __( 'Free (%d)', 'shopglut' ), cards.filter((t) => !t.pro).length ), value: 'free' },
              { label: sprintf( __( 'Pro (%d)', 'shopglut' ), cards.filter((t) => t.pro).length ), value: 'pro' },
            ]} />
          </div>
          <DesignGrid cards={shown} resetKey={tier} renderThumb={thumb} actions={(t) => (t.locked ? (
            _pg.pro ? <Button size="small" href={_pg.pro}>{__( 'Needs ShopGlut Pro', 'shopglut' )}</Button> : null
          ) : (
            <Button size="small" type={t.in_use ? 'default' : 'primary'} disabled={t.in_use || !!busy} loading={busy === t.id} onClick={async () => { setBusy(t.id); if (!(await onApply(attribute, t))) setBusy(''); }}>
              {t.in_use ? __( 'Applied', 'shopglut' ) : __( 'Apply', 'shopglut' )}
            </Button>
          ))} />
        </section>
      )}
    </Modal>
  );
}

/** The one template an attribute's swatches use now, and whether it is the attribute's own. */
function Source({ attribute }) {
  const { source } = attribute;
  let title = __( 'WooCommerce dropdown', 'shopglut' );
  let note = __( 'No template applied yet.', 'shopglut' );
  let tag = null;
  if (source === 'own') {
    title = attribute.template_title;
    tag = <Tag color="green">{__( 'This attribute only', 'shopglut' )}</Tag>;
    note = '';
  } else if (source === 'shared') {
    title = attribute.template_title;
    tag = <Tag color="blue">{__( 'Shared', 'shopglut' )}</Tag>;
    note = <>{__( 'From the style', 'shopglut' )} <a href={attribute.style_url}>{attribute.style_name}</a></>;
  } else if (source === 'type') {
    title = __( 'Automatic', 'shopglut' );
    note = __( 'Follows the attribute type.', 'shopglut' );
  }
  return (
    <div className="sg-attr-template">
      <span className="sg-attr-label">{__( 'Template', 'shopglut' )}</span>
      <div className="sg-attr-template-line"><strong>{title}</strong>{tag}</div>
      {note ? <span className="sg-muted">{note}</span> : null}
    </div>
  );
}

/** Add or edit an attribute, as WooCommerce's Products → Attributes screen does. */
function AttributeForm({ attribute, data, onSave, onClose }) {
  const [form] = Form.useForm();
  const [saving, setSaving] = useState(false);
  const editing = !!(attribute && attribute.id);

  useEffect(() => {
    if (!attribute) return;
    form.resetFields();
    form.setFieldsValue(editing
      ? { name: attribute.label, slug: attribute.slug, orderby: attribute.orderby, archives: attribute.archives }
      : { orderby: 'menu_order', archives: false });
  }, [attribute]);

  const submit = async () => {
    const v = await form.validateFields();
    setSaving(true);
    const ok = await onSave({ id: editing ? attribute.id : undefined, ...v, archives: v.archives ? 1 : 0 });
    setSaving(false);
    if (ok) onClose();
  };

  return (
    <Modal open={!!attribute} onCancel={onClose} onOk={submit} confirmLoading={saving} destroyOnClose
      okText={editing ? __( 'Update', 'shopglut' ) : __( 'Add attribute', 'shopglut' )}
      title={editing ? __( 'Edit attribute', 'shopglut' ) : __( 'Add new attribute', 'shopglut' )}>
      <Form form={form} layout="vertical" onFinish={submit}>
        <Form.Item name="name" label={__( 'Name', 'shopglut' )} extra={__( 'Name for the attribute (shown on the front-end).', 'shopglut' )} rules={[{ required: true, message: __( 'Please enter a name.', 'shopglut' ) }]}><Input /></Form.Item>
        <Form.Item name="slug" label={__( 'Slug', 'shopglut' )} extra={__( 'Unique slug/reference for the attribute; must be no more than 28 characters. Leave empty to create it from the name.', 'shopglut' )}><Input maxLength={28} /></Form.Item>
        <Form.Item name="archives" valuePropName="checked"><Checkbox>{__( 'Enable archives?', 'shopglut' )}</Checkbox></Form.Item>
        <Form.Item name="orderby" label={__( 'Default sort order', 'shopglut' )}>
          <Select options={Object.entries(data.orderbys).map(([value, label]) => ({ value, label }))} />
        </Form.Item>
      </Form>
    </Modal>
  );
}

/** The values of one attribute: list, add, edit, delete. */
function TermsManager({ attribute, onClose, onChanged }) {
  const [terms, setTerms] = useState(null);
  const [editing, setEditing] = useState(null);
  const [form] = Form.useForm();
  const [saving, setSaving] = useState(false);

  const load = () => call('terms', { attribute: attribute.taxonomy }, 'GET').then((d) => setTerms(d.terms)).catch((e) => { message.error(e.message); onClose(); });
  useEffect(() => {
    setTerms(null);
    setEditing(null);
    if (attribute) load();
  }, [attribute && attribute.taxonomy]);

  const edit = (term) => {
    setEditing(term);
    form.resetFields();
    form.setFieldsValue(term);
  };

  const save = async () => {
    const v = await form.validateFields();
    setSaving(true);
    try {
      const r = await call('term_save', { attribute: attribute.taxonomy, id: editing.id || undefined, ...v, image_id: showImage ? (editing.image_id || 0) : undefined });
      onChanged(r.attribute);
      message.success(editing.id ? __( 'Value updated.', 'shopglut' ) : __( 'Value added.', 'shopglut' ));
      setEditing(null);
      load();
    } catch (e) {
      message.error(e.message);
    } finally {
      setSaving(false);
    }
  };

  const remove = async (term) => {
    try {
      const r = await call('term_delete', { attribute: attribute.taxonomy, id: term.id });
      onChanged(r.attribute);
      load();
    } catch (e) {
      message.error(e.message);
    }
  };

  const showColor = attribute && attribute.type === 'color';
  const showLabel = attribute && attribute.type === 'button';
  const showImage = !!(attribute && attribute.wants_image);

  const pickImage = () => {
    if (!window.wp || !window.wp.media) { message.error(__( 'The media library could not be opened.', 'shopglut' )); return; }
    const frame = window.wp.media({ title: __( 'Choose an image for this value', 'shopglut' ), library: { type: 'image' }, multiple: false });
    frame.on('select', () => {
      const file = frame.state().get('selection').first().toJSON();
      const url = (file.sizes && file.sizes.thumbnail ? file.sizes.thumbnail.url : file.url);
      setEditing((e) => ({ ...e, image: url, image_id: file.id }));
    });
    frame.open();
  };

  return (
    <Modal open={!!attribute} onCancel={onClose} footer={null} width={820} destroyOnClose
      title={attribute ? sprintf( __( 'Values of “%s”', 'shopglut' ), attribute.label ) : ''}>
      {!terms ? <div className="sg-attr-loading"><Spin /></div> : (
        <>
          <div className="sg-attr-bar">
            <span className="sg-muted">{__( 'Terms are the values of an attribute, such as Red or Large.', 'shopglut' )}</span>
            <Button type="primary" icon={<PlusOutlined />} onClick={() => edit({ id: 0, name: '', slug: '', description: '', color: '', label: '' })}>{__( 'Add value', 'shopglut' )}</Button>
          </div>
          {editing ? (
            <Form form={form} layout="vertical" className="sg-attr-termform" onFinish={save}>
              <div className="sg-attr-formrow">
                <Form.Item name="name" label={__( 'Name', 'shopglut' )} rules={[{ required: true, message: __( 'Please enter a name.', 'shopglut' ) }]}><Input /></Form.Item>
                <Form.Item name="slug" label={__( 'Slug', 'shopglut' )}><Input /></Form.Item>
                {showColor ? <Form.Item name="color" label={__( 'Color', 'shopglut' )} getValueFromEvent={(e) => e.target.value}><input type="color" className="sg-attr-color" /></Form.Item> : null}
                {showLabel ? <Form.Item name="label" label={__( 'Button text', 'shopglut' )}><Input /></Form.Item> : null}
              </div>
              {showImage ? (
                <Form.Item label={__( 'Image', 'shopglut' )} extra={__( 'Shown by image templates for this value.', 'shopglut' )}>
                  <div className="sg-attr-imagepick">
                    {editing.image ? <img className="sg-attr-bigthumb" src={editing.image} alt="" /> : <span className="sg-attr-noimage">{__( 'No image', 'shopglut' )}</span>}
                    <Button icon={<PlusOutlined />} onClick={pickImage}>{editing.image ? __( 'Change image', 'shopglut' ) : __( 'Upload / choose image', 'shopglut' )}</Button>
                    {editing.image ? <Button danger icon={<DeleteOutlined />} onClick={() => setEditing((e) => ({ ...e, image: '', image_id: 0 }))}>{__( 'Remove', 'shopglut' )}</Button> : null}
                  </div>
                </Form.Item>
              ) : null}
              <Form.Item name="description" label={__( 'Description', 'shopglut' )}><Input.TextArea rows={2} /></Form.Item>
              <div className="sg-attr-actions">
                <Button type="primary" loading={saving} htmlType="submit">{editing.id ? __( 'Update', 'shopglut' ) : __( 'Add value', 'shopglut' )}</Button>
                <Button onClick={() => setEditing(null)}>{__( 'Cancel', 'shopglut' )}</Button>
              </div>
            </Form>
          ) : null}
          <Table size="small" rowKey="id" pagination={{ pageSize: 10, hideOnSinglePage: true }} dataSource={terms}
            locale={{ emptyText: __( 'No values yet.', 'shopglut' ) }}
            columns={[
              { title: __( 'Name', 'shopglut' ), dataIndex: 'name', render: (n, t) => <span>{t.color ? <i className="sg-attr-dot" style={{ background: t.color }} /> : null}{t.image ? <img className="sg-attr-thumb" src={t.image} alt="" /> : null}<strong>{n}</strong></span> },
              { title: __( 'Slug', 'shopglut' ), dataIndex: 'slug' },
              { title: __( 'Count', 'shopglut' ), dataIndex: 'count', width: 80 },
              { title: '', width: 150, render: (_, t) => (
                <span className="sg-attr-rowactions">
                  <Button size="small" icon={<EditOutlined />} onClick={() => edit(t)}>{__( 'Edit', 'shopglut' )}</Button>
                  <Popconfirm title={__( 'Delete this value?', 'shopglut' )} okText={__( 'Delete', 'shopglut' )} okButtonProps={{ danger: true }} onConfirm={() => remove(t)}>
                    <Button size="small" danger icon={<DeleteOutlined />}>{__( 'Delete', 'shopglut' )}</Button>
                  </Popconfirm>
                </span>
              ) },
            ]} />
          
        </>
      )}
    </Modal>
  );
}

/** Variation Swatches → Attributes: add, edit and delete attributes and values, and pick each one's swatch style. */
export default function SwatchAttributes() {
  const [data, setData] = useState(null);
  const [error, setError] = useState('');
  const [picking, setPicking] = useState(null);
  const [form, setForm] = useState(null);
  const [terms, setTerms] = useState(null);
  const [busy, setBusy] = useState('');

  const load = useCallback(() => {
    call('attributes', {}, 'GET').then(setData).catch((e) => setError(e.message));
  }, []);
  useEffect(load, [load]);

  const replace = (next) => {
    setData((d) => {
      const known = d.attributes.some((a) => a.id === next.id);
      return { ...d, attributes: known ? d.attributes.map((a) => (a.id === next.id ? next : a)) : [...d.attributes, next] };
    });
    setTerms((t) => (t && t.id === next.id ? next : t));
  };

  const run = async (key, action, payload, done) => {
    setBusy(key);
    try {
      const result = await call(action, payload);
      if (result.attribute) replace(result.attribute);
      if (done) message.success(done);
      return result;
    } catch (e) {
      message.error(e.message);
      return null;
    } finally {
      setBusy('');
    }
  };

  const save = async (values) => !!(await run('save', 'attribute_save', values, values.id ? __( 'Attribute updated.', 'shopglut' ) : __( 'Attribute added.', 'shopglut' )));

  const remove = async (a) => {
    const result = await run('delete', 'attribute_delete', { attribute: a.taxonomy }, __( 'Attribute deleted.', 'shopglut' ));
    if (result) setData((d) => ({ ...d, attributes: d.attributes.filter((x) => x.id !== a.id) }));
  };

  const apply = async (attribute, template) => {
    const result = await run('apply', 'attribute_apply', { attribute: attribute.taxonomy, template: template.id }, sprintf( __( '“%1$s” now uses “%2$s”.', 'shopglut' ), attribute.label, template.title ));
    if (result) setPicking(null);
    return !!result;
  };

  const customize = async (attribute) => {
    const result = await run('customize-' + attribute.taxonomy, 'attribute_customize', { attribute: attribute.taxonomy });
    if (result) window.location.href = result.edit_url;
  };

  return (
    <div className="sg-page">
      <Header />
      <div className="sg-body">
        <ModuleHeader
          module={_admin.module}
          description={__( 'Add, edit and delete attributes and their values, and give each its own swatch template and appearance.', 'shopglut' )}
        />
        {error ? <Empty description={error} /> : null}
        {!data && !error ? <div className="sg-attr-loading"><Spin /></div> : null}
        {data ? (
          <>
            <div className="sg-attr-bar">
              <p className="sg-muted">{__( 'These are the store’s global attributes, the same ones as under Products → Attributes. Attributes typed on a single product are set in that product’s Swatches tab or under Settings.', 'shopglut' )}</p>
              {data.can_manage ? <Button type="primary" icon={<PlusOutlined />} onClick={() => setForm({})}>{__( 'Add attribute', 'shopglut' )}</Button> : null}
            </div>
            {data.attributes.length ? (
              <ul className="sg-attr-grid">
                {data.attributes.map((a) => (
                  <li key={a.taxonomy} className="sg-attr-card" data-attribute={a.taxonomy}>
                    <div className="sg-attr-head">
                      <div>
                        <h3>{a.label}</h3>
                        <span className="sg-muted">{sprintf( __( '%1$s · %2$d values', 'shopglut' ), a.slug, a.terms )}</span>
                      </div>
                      {data.can_manage ? (
                        <span className="sg-attr-rowactions">
                          <Button size="small" icon={<EditOutlined />} onClick={() => setForm(a)}>{__( 'Edit', 'shopglut' )}</Button>
                          <Popconfirm title={__( 'Delete this attribute?', 'shopglut' )} description={__( 'Its values are deleted too. Products keep their other data.', 'shopglut' )} okText={__( 'Delete', 'shopglut' )} okButtonProps={{ danger: true }} onConfirm={() => remove(a)}>
                            <Button size="small" danger icon={<DeleteOutlined />}>{__( 'Delete', 'shopglut' )}</Button>
                          </Popconfirm>
                        </span>
                      ) : null}
                    </div>
                    <SwatchPreview preview={a.preview} styles={data.styles} />
                    {a.sample ? <p className="sg-muted sg-attr-sample">{__( 'Sample values: add values to this attribute to see your own.', 'shopglut' )}</p> : null}
                    <div className="sg-attr-terms">
                      <span className="sg-muted">{a.term_names.length ? a.term_names.join(', ') + (a.terms > a.term_names.length ? '…' : '') : __( 'No values yet.', 'shopglut' )}</span>
                      <Button size="small" icon={a.terms ? <UnorderedListOutlined /> : <PlusOutlined />} onClick={() => setTerms(a)}>{a.terms ? __( 'Configure terms', 'shopglut' ) : __( 'Add terms', 'shopglut' )}</Button>
                    </div>
                    <Source attribute={a} />
                    <div className="sg-attr-actions">
                      <Button type="primary" icon={<AppstoreOutlined />} onClick={() => setPicking(a)}>{__( 'Choose template', 'shopglut' )}</Button>
                      <Button icon={<BgColorsOutlined />} loading={busy === 'customize-' + a.taxonomy} onClick={() => customize(a)}>{__( 'Customize appearance', 'shopglut' )}</Button>
                      {a.source === 'own' ? (
                        <Popconfirm title={__( 'Stop using this attribute’s own style?', 'shopglut' )} description={__( 'The style is kept as a draft with your settings.', 'shopglut' )} okText={__( 'Stop using it', 'shopglut' )} onConfirm={() => run('reset', 'attribute_reset', { attribute: a.taxonomy }, __( 'Done.', 'shopglut' ))}>
                          <Button icon={<UndoOutlined />}>{__( 'Reset', 'shopglut' )}</Button>
                        </Popconfirm>
                      ) : null}
                    </div>
                  </li>
                ))}
              </ul>
            ) : (
              <Empty description={__( 'The store has no attributes yet.', 'shopglut' )}>{data.can_manage ? <Button type="primary" onClick={() => setForm({})}>{__( 'Add an attribute', 'shopglut' )}</Button> : null}</Empty>
            )}
          </>
        ) : null}
        {data ? <AttributeForm attribute={form} data={data} onSave={save} onClose={() => setForm(null)} /> : null}
        <TermsManager attribute={terms} onClose={() => setTerms(null)} onChanged={replace} />
        <TemplatePicker attribute={picking} onApply={apply} onClose={() => setPicking(null)} />
      </div>
    </div>
  );
}
