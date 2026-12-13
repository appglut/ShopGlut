import React, { useState } from 'react';
import { Button, Modal, Segmented } from 'antd';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faArrowUpRightFromSquare } from '@fortawesome/free-solid-svg-icons';
import { __, sprintf } from '@wordpress/i18n';

const WIDTHS = { desktop: '100%', tablet: '820px', mobile: '390px' };

/** A template's original design in a window: { title, original: { type: 'page' | 'image', url } }. */
export default function OriginalPreview({ item, onClose, heading }) {
  const [device, setDevice] = useState('desktop');
  const original = item && item.original;
  return (
    <Modal
      open={!!original}
      onCancel={onClose}
      footer={null}
      destroyOnClose
      width="100vw"
      style={{ top: 0, margin: 0, maxWidth: '100vw', paddingBottom: 0 }}
      rootClassName="sg-modal sg-original"
      title={original ? (
        <div className="sg-original-bar">
          <span className="sg-original-title" title={item.title}>{sprintf( heading || __( 'Original design: %s', 'shopglut' ), item.title )}</span>
          {original.type === 'page' ? (
            <Segmented value={device} onChange={setDevice} options={[
              { value: 'desktop', label: __( 'Desktop', 'shopglut' ) },
              { value: 'tablet', label: __( 'Tablet', 'shopglut' ) },
              { value: 'mobile', label: __( 'Mobile', 'shopglut' ) },
            ]} />
          ) : null}
          <Button href={original.url} target="_blank" rel="noopener" icon={<FontAwesomeIcon icon={faArrowUpRightFromSquare} />}>{__( 'New tab', 'shopglut' )}</Button>
        </div>
      ) : ''}
    >
      {original ? (
        <div className="sg-original-stage">
          {original.type === 'page'
            ? <iframe src={original.url} title={item.title} sandbox="allow-scripts allow-same-origin" style={{ width: WIDTHS[device] }} />
            : <img src={original.url} alt={item.title} />}
        </div>
      ) : null}
    </Modal>
  );
}
