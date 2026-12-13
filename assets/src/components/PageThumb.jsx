import React, { useEffect, useRef, useState } from 'react';

/** A preview page drawn small. The frame is only created once the card is close to the screen. */
export default function PageThumb({ src, title }) {
  const box = useRef(null);
  const [seen, setSeen] = useState(false);
  const [scale, setScale] = useState(0.18);

  useEffect(() => {
    const el = box.current;
    const near = new IntersectionObserver(([entry]) => entry.isIntersecting && setSeen(true), { rootMargin: '300px' });
    const size = new ResizeObserver(() => setScale(el.clientWidth / 1280));
    near.observe(el);
    size.observe(el);
    return () => { near.disconnect(); size.disconnect(); };
  }, []);

  return (
    <span className="sg-page-thumb" ref={box}>
      {seen ? <iframe src={src} title={title} sandbox="allow-scripts allow-same-origin" scrolling="no" tabIndex={-1} loading="lazy" style={{ transform: `scale(${scale})` }} /> : null}
    </span>
  );
}
