import { HTMLAttributes } from 'react'
import { cn } from '@/lib/utils/cn'

interface CardProps extends HTMLAttributes<HTMLDivElement> {}

export function Card({ className, children, ...props }: CardProps) {
  return (
    <div className={cn('rounded-2xl bg-white shadow-sm border border-gray-100 p-4', className)} {...props}>
      {children}
    </div>
  )
}

