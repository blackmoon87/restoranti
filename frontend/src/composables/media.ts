import { createFolder, destroy, get, update } from '@/api/media/media.ts'

export function useMedia () {
  return { get, update, destroy, createFolder }
}
