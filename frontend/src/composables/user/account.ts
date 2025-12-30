import { me, updatePassword, updateProfile } from '@/api/user/account.ts'

export function useAccount () {
  return { me, updateProfile, updatePassword }
}
