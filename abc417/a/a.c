#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,a,b;
  char s[24];
  scanf("%d %d %d",&n,&a,&b);
  scanf("%s",s);
  for (int i = a; i < n-b; i++) {
	putchar(s[i]);
  }
  puts("");
  return 0;
}
