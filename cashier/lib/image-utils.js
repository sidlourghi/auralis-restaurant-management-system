

export function normalizeImagePath(path) {
    if (!path) return null
 
    if (path.includes("//images/")) {
      path = path.replace("//images/", "/images/")
    }
  
    if (!path.startsWith("http") && !path.startsWith("/images/")) {
      path = `/images/${path}`
    }
 
    path = path.replace(/([^:])\/+/g, "$1/")
  
    return path
  }
  

  export function getFullImageUrl(path, serverUrl = null) {
    if (!path) return null
    if (path.startsWith("http")) {
      return path
    }
  
    const normalizedPath = normalizeImagePath(path)
  

    if (serverUrl) {

      const baseUrl = serverUrl.endsWith("/") ? serverUrl.slice(0, -1) : serverUrl
      return `${baseUrl}${normalizedPath}`
    }
  
    return normalizedPath
  }
  

  export function getImageFilename(path) {
    if (!path) return null

    const parts = path.split("/")
    return parts[parts.length - 1]
  }
  