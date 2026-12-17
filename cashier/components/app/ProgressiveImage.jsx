"use client"

import { useRef, useState } from "react"

const ProgressiveImage = ({ src, alt, fallbackSrc, className = "", style }) => {
  const [loaded, setLoaded] = useState(false)
  const [currentSrc, setCurrentSrc] = useState(src)
  const triedFallback = useRef(false)

  const imgRef = (node) => {
    if (node && node.complete && node.naturalWidth > 0) {
      setLoaded(true)
    }
  }

  const handleError = () => {
    if (!triedFallback.current) {
      triedFallback.current = true
      setCurrentSrc(fallbackSrc)
    }
    setLoaded(true)
  }

  return (
    <div className={`relative overflow-hidden ${className}`} style={{ aspectRatio: "1/1", ...style }}>
      <img
        ref={imgRef}
        src={currentSrc || fallbackSrc}
        alt={alt}
        loading="lazy"
        onLoad={() => setLoaded(true)}
        onError={handleError}
        className={`absolute inset-0 w-full h-full object-cover transition-all duration-500 ease-out ${
          loaded ? "opacity-100 blur-none scale-100" : "opacity-0 blur-xl scale-105"
        }`}
      />
    </div>
  )
}

export default ProgressiveImage
