import { Message } from '@/types'
import { cn } from '@/lib/utils/cn'

export default function MessageBubble({ message }: { message: Message }) {
  const isOwn = message.is_own

  return (
    <div className={cn('flex', isOwn ? 'justify-end' : 'justify-start')}>
      <div className={cn(
        'max-w-xs px-4 py-2 rounded-2xl text-sm',
        isOwn ? 'bg-primary text-white rounded-br-sm' : 'bg-white text-gray-800 shadow-sm rounded-bl-sm'
      )}>
        <p>{message.content}</p>
        <p className={cn('text-xs mt-1', isOwn ? 'text-white/70' : 'text-gray-400')}>
          {new Date(message.sent_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
        </p>
      </div>
    </div>
  )
}

